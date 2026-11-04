<?php

namespace App\Services;

use App\Models\Business;
use App\Models\HealthScore;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Skor kesehatan usaha 0-100 dari data 30 hari terakhir dibanding 30 hari sebelumnya.
 * Bobot: profitabilitas 30, arus kas 25, pertumbuhan 20, efisiensi 15, pasar 10.
 * Jika kuesioner organisasi sudah diisi, skor akhir = 85% keuangan + 15% organisasi.
 */
class HealthScoreService
{
    public function __construct(private AnalyticsService $analytics) {}

    public function compute(Business $biz): array
    {
        $today = Carbon::today();
        $from = $today->copy()->subDays(29);
        $prevTo = $from->copy()->subDay();
        $prevFrom = $prevTo->copy()->subDays(29);
        $prev2To = $prevFrom->copy()->subDay();
        $prev2From = $prev2To->copy()->subDays(29);

        $cur = $this->analytics->summary($biz, $from, $today);
        $prev = $this->analytics->summary($biz, $prevFrom, $prevTo);
        $prev2 = $this->analytics->summary($biz, $prev2From, $prev2To);
        $items = $this->analytics->items($biz, $from, $today);

        $org = $biz->assessment;
        $survey = $biz->surveys()->latest('id')->first();
        $komponen = array_values(array_filter([$org?->skor, $survey?->skor100], fn ($v) => $v !== null));
        $orgSkor = $komponen ? array_sum($komponen) / count($komponen) : null;
        $kelengkapan = $this->completeness($biz, $from, $today);

        $metrics = [
            'cur' => $cur, 'prev' => $prev, 'prev2' => $prev2,
            'kelengkapan' => $kelengkapan,
            'top_share' => $cur['omzet'] > 0 && $items->isNotEmpty() ? $items->max('omzet') / $cur['omzet'] : 0,
            'jumlah_item' => $items->count(),
            'marketing' => (int) DB::table('expenses')->where('business_id', $biz->id)
                ->where('kategori', 'marketing')
                ->whereBetween('tanggal', [$from->toDateString(), $today->toDateString()])->sum('jumlah'),
            'org' => $org?->jawaban ?? [],
            'org_skor' => $orgSkor !== null ? (int) round($orgSkor) : null,
            'survey' => $survey?->skor_faktor ?? [],
            'survey_total' => $survey?->total_skor,
        ];

        if ($cur['omzet'] <= 0) {
            return [
                'ada_data' => false, 'total' => 0, 'label' => 'Belum ada data',
                'dimensi' => [], 'metrics' => $metrics, 'kelengkapan' => $kelengkapan,
            ];
        }

        // --- Hitung indikator ---
        $margin = $cur['margin'];
        $ideal = $biz->marginIdeal();
        $totalBiaya = $cur['hpp'] + $cur['biaya'];
        $rasioKas = $totalBiaya > 0 ? $cur['omzet'] / $totalBiaya : 2.0;
        $rasioBiaya = $totalBiaya / $cur['omzet'];
        $growth = $prev['omzet'] > 0 ? ($cur['omzet'] - $prev['omzet']) / $prev['omzet'] : null;
        $trxGrowth = $prev['transaksi'] > 0 ? ($cur['transaksi'] - $prev['transaksi']) / $prev['transaksi'] : null;

        $dimensi = [
            'profit' => [
                'label' => 'Profitabilitas', 'bobot' => 30,
                'skor' => $this->scale($margin, [[-0.10, 0], [0.0, 30], [$ideal / 2, 70], [$ideal, 100]]),
                'info' => 'Margin laba bersih ' . \App\Support\Fmt::pct($margin) . ' (target ' . \App\Support\Fmt::pct($ideal, 0) . ')',
            ],
            'kas' => [
                'label' => 'Arus kas', 'bobot' => 25,
                'skor' => $this->scale($rasioKas, [[0.8, 0], [1.0, 40], [1.2, 75], [1.5, 100]]),
                'info' => 'Uang masuk ' . number_format($rasioKas, 2, ',', '.') . 'x dari total biaya',
            ],
            'tumbuh' => [
                'label' => 'Pertumbuhan', 'bobot' => 20,
                'skor' => $growth === null ? 60 : $this->scale($growth, [[-0.15, 0], [0.0, 60], [0.10, 100]]),
                'info' => $growth === null ? 'Belum ada periode pembanding' : 'Omzet ' . ($growth >= 0 ? 'naik ' : 'turun ') . \App\Support\Fmt::pct(abs($growth)) . ' dari 30 hari sebelumnya',
            ],
            'efisiensi' => [
                'label' => 'Efisiensi biaya', 'bobot' => 15,
                'skor' => $this->scale($rasioBiaya, [[0.60, 100], [0.80, 50], [0.95, 0]]),
                'info' => 'Biaya menghabiskan ' . \App\Support\Fmt::pct($rasioBiaya, 0) . ' dari omzet',
            ],
            'pasar' => [
                'label' => 'Pelanggan & pasar', 'bobot' => 10,
                'skor' => $trxGrowth === null ? 60 : $this->scale($trxGrowth, [[-0.20, 0], [0.0, 60], [0.15, 100]]),
                'info' => $trxGrowth === null ? 'Belum ada periode pembanding' : 'Jumlah transaksi ' . ($trxGrowth >= 0 ? 'naik ' : 'turun ') . \App\Support\Fmt::pct(abs($trxGrowth), 0),
            ],
        ];

        $keuangan = 0.0;
        foreach ($dimensi as $k => $d) {
            $dimensi[$k]['skor'] = (int) round($d['skor']);
            $keuangan += $d['skor'] * $d['bobot'] / 100;
        }

        $total = $orgSkor !== null ? $keuangan * 0.85 + $orgSkor * 0.15 : $keuangan;
        $total = (int) round(max(0, min(100, $total)));

        return [
            'ada_data' => true,
            'total' => $total,
            'label' => $this->label($total),
            'dimensi' => $dimensi,
            'metrics' => $metrics,
            'kelengkapan' => $kelengkapan,
        ];
    }

    public function save(Business $biz, array $health): void
    {
        if (! $health['ada_data']) {
            return;
        }

        HealthScore::updateOrCreate(
            ['business_id' => $biz->id, 'periode' => Carbon::today()->toDateString()],
            [
                'skor_total' => $health['total'],
                'skor_dimensi' => collect($health['dimensi'])->map(fn ($d) => $d['skor'])->all(),
                'kelengkapan_data' => $health['kelengkapan'],
            ]
        );
    }

    public function label(int $skor): string
    {
        return $skor >= 75 ? 'Sehat' : ($skor >= 50 ? 'Cukup' : 'Perlu perhatian');
    }

    /** Kelengkapan data 0-100: hari berjualan tercatat (20 hari = penuh), dipotong jika belum ada pengeluaran. */
    private function completeness(Business $biz, Carbon $from, Carbon $to): int
    {
        $days = (int) DB::table('transactions')->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])
            ->distinct()->count('tanggal');

        $score = min(100, (int) round($days / 20 * 100));

        $hasExpense = DB::table('expenses')->where('business_id', $biz->id)
            ->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])->exists();

        return $hasExpense ? $score : min($score, 70);
    }

    /** Interpolasi linear antar titik [nilai, skor]; di luar rentang dipotong ke ujung. */
    private function scale(float $v, array $pts): float
    {
        if ($v <= $pts[0][0]) {
            return $pts[0][1];
        }
        for ($i = 1; $i < count($pts); $i++) {
            [$x0, $y0] = $pts[$i - 1];
            [$x1, $y1] = $pts[$i];
            if ($v <= $x1) {
                return $y0 + ($y1 - $y0) * ($v - $x0) / ($x1 - $x0);
            }
        }
        return (float) end($pts)[1];
    }
}
