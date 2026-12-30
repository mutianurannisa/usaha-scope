<?php

namespace App\Services;

use App\Models\Business;
use App\Support\Fmt;

/**
 * Menyusun "bahan jawaban" untuk chatbot: data usaha, hasil kuesioner, skor kesehatan,
 * ringkasan keuangan, dan rekomendasi milik pengguna yang sedang login.
 * Teks ini dikirim ke Gemini bersama pertanyaan pengguna agar jawabannya sesuai datanya.
 */
class ChatContextService
{
    public function __construct(private HealthScoreService $health) {}

    /** Instruksi sistem (aturan main) untuk AI. */
    public function instruksi(): string
    {
        return <<<'TXT'
Kamu adalah asisten bisnis di website Usaha Scope untuk pemilik UMKM di Indonesia.
Aturan:
1. Jawab dalam bahasa Indonesia yang sederhana, ramah, dan singkat (maksimal sekitar 200 kata kecuali diminta rinci).
2. Gunakan HANYA data pada bagian DATA USAHA di bawah. Jangan mengarang angka. Jika data yang ditanyakan tidak ada, katakan belum ada dan arahkan pengguna ke menu yang sesuai (Kuesioner, Penjualan, Pengeluaran).
3. Jika pengguna meminta rekomendasi setelah mengisi kuesioner, mulai dari faktor dengan skor terendah dan pernyataan yang dijawab rendah. Beri 3 sampai 5 langkah konkret berurutan prioritas, sebutkan alasannya dengan merujuk skor atau jawaban pengguna.
4. Kamu bukan penasihat keuangan, pajak, atau hukum berlisensi. Untuk keputusan besar, sarankan berkonsultasi dengan pendamping UMKM atau profesional.
5. Jangan meminta atau menyimpan data pribadi sensitif. Jangan membahas usaha atau pengguna lain.
TXT;
    }

    /** Ringkasan data usaha pengguna dalam bentuk teks. */
    public function untuk(Business $biz): string
    {
        $b = [];
        $b[] = 'DATA USAHA';
        $b[] = '- Nama usaha: ' . $biz->nama . '; jenis: ' . config("umkm.jenis_usaha.{$biz->jenis_usaha}.label", $biz->jenis_usaha)
            . ($biz->kota ? '; kota: ' . $biz->kota : '');

        // ---------- Kuesioner kesehatan organisasi (6 faktor) ----------
        $s = $biz->surveys()->latest('id')->first();
        $faktor = config('kesehatan.faktor');

        $b[] = '';
        if ($s) {
            $b[] = 'HASIL KUESIONER KESEHATAN ORGANISASI TERAKHIR (diisi ' . $s->created_at->format('d-m-Y') . ')';
            $b[] = '- Total skor: ' . number_format($s->total_skor, 1, ',', '.') . ' dari 30; status: ' . str_replace('_', ' ', $s->status) . ' (' . $s->label . ')';
            $b[] = '- Catatan sistem: ' . $s->rekomendasi;
            $b[] = '- Skor per faktor (skala 1 sampai 5):';
            foreach ($faktor as $k => $def) {
                $b[] = '  * ' . $def['label'] . ': ' . number_format($s->skor_faktor[$k] ?? 0, 1, ',', '.');
            }

            $rendah = [];
            foreach ($faktor as $def) {
                foreach ($def['pertanyaan'] as $qk => $teks) {
                    $v = (int) ($s->jawaban[$qk] ?? 0);
                    if ($v >= 1 && $v <= 2) {
                        $rendah[] = '  * [' . $def['label'] . '] ' . $teks . ' (jawaban ' . $v . ' dari 5)';
                    }
                }
            }
            if ($rendah) {
                $b[] = '- Pernyataan yang dijawab rendah (1 atau 2):';
                array_push($b, ...array_slice($rendah, 0, 10));
            }

            $lemah = collect($s->skor_faktor)->filter(fn ($v) => $v < 3.5)->sort();
            if ($lemah->isNotEmpty()) {
                $b[] = '- Faktor yang perlu diperkuat beserta saran dasar:';
                foreach ($lemah as $k => $v) {
                    if (isset($faktor[$k])) {
                        $b[] = '  * ' . $faktor[$k]['label'] . ' (' . number_format($v, 1, ',', '.') . '): ' . $faktor[$k]['saran'];
                    }
                }
            }
        } else {
            $b[] = 'KUESIONER KESEHATAN ORGANISASI: belum diisi. Jika ditanya soal hasil kuesioner, arahkan pengguna mengisi menu Kuesioner.';
        }

        // ---------- Checklist kesiapan usaha ----------
        $a = $biz->assessment;
        if ($a) {
            $b[] = '';
            $b[] = 'CHECKLIST KESIAPAN USAHA (skor ' . $a->skor . ' dari 100)';
            foreach (config('umkm.kuesioner') as $k => $teks) {
                $b[] = '- ' . $teks . ': ' . (! empty($a->jawaban[$k]) ? 'Ya' : 'Belum');
            }
        }

        // ---------- Skor kesehatan usaha & keuangan 30 hari ----------
        $h = $this->health->compute($biz);
        $b[] = '';
        if ($h['ada_data']) {
            $c = $h['metrics']['cur'];
            $b[] = 'SKOR KESEHATAN USAHA: ' . $h['total'] . ' dari 100 (' . $h['label'] . ')';
            foreach ($h['dimensi'] as $d) {
                $b[] = '- ' . $d['label'] . ': ' . $d['skor'] . ' (' . $d['info'] . ')';
            }
            $b[] = '';
            $b[] = 'KEUANGAN 30 HARI TERAKHIR';
            $b[] = '- Omzet ' . Fmt::rp($c['omzet']) . '; HPP ' . Fmt::rp($c['hpp']) . '; pengeluaran ' . Fmt::rp($c['biaya'])
                . '; laba bersih ' . Fmt::rp($c['laba_bersih']) . ' (margin ' . Fmt::pct($c['margin']) . '); transaksi ' . $c['transaksi'];
        } else {
            $b[] = 'KEUANGAN: belum ada data penjualan dalam 30 hari terakhir.';
        }

        // ---------- Rekomendasi aktif ----------
        $recs = $biz->recommendations()
            ->whereIn('status', ['baru', 'dikerjakan'])
            ->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
            ->limit(6)->get();

        if ($recs->isNotEmpty()) {
            $b[] = '';
            $b[] = 'REKOMENDASI AKTIF DI SISTEM';
            foreach ($recs as $r) {
                $b[] = '- [' . $r->prioritas . '] ' . $r->judul . ': ' . $r->langkah;
            }
        }

        return implode("\n", $b);
    }
}
