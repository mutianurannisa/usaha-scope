<?php

namespace App\Services;

use App\Models\Business;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /** Tentukan periode dari ?range=7|30|90|bulan|kustom (&from=&to=) beserta periode pembandingnya. */
    public function range(Request $request): array
    {
        $today = Carbon::today();
        $key = (string) $request->query('range', '30');
        $from = null;
        $to = $today->copy();

        if ($key === 'bulan') {
            $from = $today->copy()->startOfMonth();
        } elseif ($key === 'kustom') {
            try {
                $f = Carbon::createFromFormat('Y-m-d', (string) $request->query('from'))->startOfDay();
                $t = Carbon::createFromFormat('Y-m-d', (string) $request->query('to'))->startOfDay();
                if ($f->lte($t) && $f->diffInDays($t) <= 365) {
                    $from = $f;
                    $to = $t;
                }
            } catch (\Throwable $e) {
                // abaikan, pakai default
            }
        }

        if (! $from) {
            $key = in_array($key, ['7', '30', '90'], true) ? $key : '30';
            $from = $today->copy()->subDays((int) $key - 1);
        }

        $len = (int) $from->diffInDays($to) + 1;
        $prevTo = $from->copy()->subDay();
        $prevFrom = $prevTo->copy()->subDays($len - 1);

        return [
            'key' => $key, 'from' => $from, 'to' => $to,
            'prevFrom' => $prevFrom, 'prevTo' => $prevTo, 'days' => $len,
        ];
    }

    public function summary(Business $biz, Carbon $from, Carbon $to): array
    {
        $t = DB::table('transactions')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('COALESCE(SUM(total),0) AS omzet, COALESCE(SUM(hpp_total),0) AS hpp, COUNT(*) AS jumlah')
            ->first();

        $biaya = (int) DB::table('expenses')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->sum('jumlah');

        $omzet = (int) $t->omzet;
        $hpp = (int) $t->hpp;
        $jumlah = (int) $t->jumlah;
        $labaKotor = $omzet - $hpp;
        $labaBersih = $labaKotor - $biaya;

        return [
            'omzet' => $omzet,
            'hpp' => $hpp,
            'biaya' => $biaya,
            'total_biaya' => $hpp + $biaya,
            'laba_kotor' => $labaKotor,
            'laba_bersih' => $labaBersih,
            'transaksi' => $jumlah,
            'rata_rata' => $jumlah > 0 ? (int) round($omzet / $jumlah) : 0,
            'margin' => $omzet > 0 ? $labaBersih / $omzet : 0.0,
        ];
    }

    /** Omzet & laba bersih per hari (hari tanpa data diisi 0). */
    public function trend(Business $biz, Carbon $from, Carbon $to): array
    {
        $sales = DB::table('transactions')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->groupBy('tanggal')
            ->selectRaw('tanggal, SUM(total) AS o, SUM(hpp_total) AS h')
            ->get()->keyBy('tanggal');

        $exp = DB::table('expenses')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->groupBy('tanggal')
            ->selectRaw('tanggal, SUM(jumlah) AS j')
            ->get()->keyBy('tanggal');

        $labels = $omzet = $laba = [];
        for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
            $k = $d->toDateString();
            $o = (int) ($sales[$k]->o ?? 0);
            $h = (int) ($sales[$k]->h ?? 0);
            $e = (int) ($exp[$k]->j ?? 0);
            $labels[] = $d->locale('id')->translatedFormat('j M');
            $omzet[] = $o;
            $laba[] = $o - $h - $e;
        }

        return compact('labels', 'omzet', 'laba');
    }

    /** Ringkasan per item: omzet, jumlah terjual, laba kotor, margin. */
    public function items(Business $biz, Carbon $from, Carbon $to)
    {
        return DB::table('transactions')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->groupBy('nama_item')
            ->selectRaw('nama_item, SUM(total) AS omzet, SUM(qty) AS qty, SUM(total - hpp_total) AS laba')
            ->get()
            ->map(fn ($r) => [
                'nama' => $r->nama_item,
                'omzet' => (int) $r->omzet,
                'qty' => (int) $r->qty,
                'laba' => (int) $r->laba,
                'margin' => $r->omzet > 0 ? $r->laba / $r->omzet : 0,
            ]);
    }

    public function expenseBreakdown(Business $biz, Carbon $from, Carbon $to): array
    {
        $rows = DB::table('expenses')
            ->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->groupBy('kategori')
            ->selectRaw('kategori, SUM(jumlah) AS jumlah')
            ->orderByDesc('jumlah')
            ->get();

        $names = config('umkm.kategori_biaya');

        return [
            'labels' => $rows->map(fn ($r) => $names[$r->kategori] ?? $r->kategori)->all(),
            'values' => $rows->map(fn ($r) => (int) $r->jumlah)->all(),
        ];
    }
}
