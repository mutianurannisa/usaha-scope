<?php

namespace App\Services;

use App\Models\Business;
use App\Support\Fmt;

/** Rekomendasi berbasis aturan: kondisi -> masalah, penyebab, langkah konkret, prioritas. */
class RecommendationService
{
    public function rules(Business $biz, array $health): array
    {
        if (! $health['ada_data']) {
            return [];
        }

        $m = $health['metrics'];
        $cur = $m['cur'];
        $out = [];

        // R01 - HPP terlalu tinggi
        $hppRatio = $cur['omzet'] > 0 ? $cur['hpp'] / $cur['omzet'] : 0;
        if ($hppRatio > $biz->hppMaks()) {
            $out[] = $this->rule('R01', 'tinggi', 'Biaya pokok produk terlalu tinggi',
                'HPP menghabiskan ' . Fmt::pct($hppRatio, 0) . ' omzet, batas wajar usaha sejenis sekitar ' . Fmt::pct($biz->hppMaks(), 0) . '.',
                'Bandingkan harga 2-3 pemasok, beli dalam jumlah lebih besar untuk bahan yang cepat habis, dan naikkan harga 5-8% pada produk dengan margin terendah.');
        }

        // R02 - omzet turun dua periode berturut-turut
        if ($m['prev']['omzet'] > 0 && $m['prev2']['omzet'] > 0
            && $cur['omzet'] < $m['prev']['omzet'] && $m['prev']['omzet'] < $m['prev2']['omzet']) {
            $out[] = $this->rule('R02', 'tinggi', 'Omzet turun dua periode berturut-turut',
                'Omzet 30 hari terakhir ' . Fmt::rp($cur['omzet']) . ', lebih rendah dari dua periode sebelumnya.',
                'Tanyakan ke pelanggan lama kenapa jarang membeli, buat promo paket atau bundling selama 2 minggu, dan aktifkan penjualan lewat WhatsApp, media sosial, atau marketplace.');
        }

        // R03 - ketergantungan pada satu produk
        if ($m['top_share'] > 0.6 && $m['jumlah_item'] >= 1) {
            $out[] = $this->rule('R03', 'sedang', 'Penjualan bergantung pada satu produk',
                'Satu produk menyumbang ' . Fmt::pct($m['top_share'], 0) . ' dari omzet.',
                'Tambahkan 1-2 produk pelengkap atau varian baru, dan tawarkan sebagai paket dengan produk andalan.');
        }

        // R04 - belum ada biaya pemasaran
        if ($m['marketing'] <= 0) {
            $out[] = $this->rule('R04', 'sedang', 'Belum ada anggaran pemasaran',
                'Tidak ada pengeluaran pemasaran dalam 30 hari terakhir.',
                'Sisihkan 3-5% omzet untuk pemasaran. Mulai dari foto produk yang rapi, konten rutin di media sosial, atau iklan kecil dengan target satu area.');
        }

        // R05 - kas bersih negatif
        if ($cur['laba_bersih'] < 0) {
            $out[] = $this->rule('R05', 'tinggi', 'Pengeluaran lebih besar dari pemasukan',
                'Laba bersih 30 hari terakhir ' . Fmt::rp($cur['laba_bersih']) . '.',
                'Tunda pengeluaran yang belum mendesak, tagih piutang yang tertunda, dan cek tiga biaya terbesar untuk dicari yang bisa dikurangi.');
        } elseif ($cur['margin'] < $biz->marginIdeal() / 2) {
            // R08 - margin tipis
            $out[] = $this->rule('R08', 'sedang', 'Margin laba masih tipis',
                'Margin laba bersih ' . Fmt::pct($cur['margin']) . ', target usaha sejenis sekitar ' . Fmt::pct($biz->marginIdeal(), 0) . '.',
                'Hentikan atau naikkan harga produk yang margin-nya paling kecil, dan kurangi biaya tetap yang jarang terpakai.');
        }

        // R06 - data kurang lengkap
        if ($m['kelengkapan'] < 60) {
            $out[] = $this->rule('R06', 'rendah', 'Pencatatan belum lengkap',
                'Kelengkapan data baru ' . $m['kelengkapan'] . '%, jadi skor bisa kurang akurat.',
                'Catat penjualan setiap hari, ideal sebelum tutup toko, dan catat juga semua pengeluaran, termasuk yang kecil.');
        }

        // R07 - legalitas
        $org = $m['org'];
        if (! empty($org) && (empty($org['nib']) || empty($org['npwp']))) {
            $out[] = $this->rule('R07', 'sedang', 'Legalitas usaha belum lengkap',
                'NIB atau NPWP belum dimiliki.',
                'Urus NIB lewat oss.go.id (gratis) dan NPWP di kantor pajak atau DJP Online. Keduanya memudahkan akses pembiayaan dan program UMKM.');
        }

        // R10-R15 - faktor kesehatan organisasi dari kuesioner (skala 1-5)
        foreach ($m['survey'] ?? [] as $key => $nilai) {
            $f = config("kesehatan.faktor.$key");
            if ($f && $nilai < 3.0) {
                $out[] = $this->rule($f['kode'], $nilai < 2.5 ? 'tinggi' : 'sedang',
                    'Perkuat faktor: ' . $f['label'],
                    'Skor ' . $f['label'] . ' di kuesioner organisasi hanya ' . number_format($nilai, 1, ',', '.') . ' dari 5.',
                    $f['saran']);
            }
        }

        return $out;
    }

    /** Sinkronkan hasil aturan dengan tabel rekomendasi tanpa menimpa pilihan pengguna. */
    public function sync(Business $biz, array $health): void
    {
        $rules = collect($this->rules($biz, $health));
        $kode = $rules->pluck('kode_aturan')->all();

        // Hapus rekomendasi baru yang kondisinya sudah tidak berlaku
        $biz->recommendations()->where('status', 'baru')->whereNotIn('kode_aturan', $kode)->delete();

        foreach ($rules as $r) {
            $existing = $biz->recommendations()->where('kode_aturan', $r['kode_aturan'])->latest('id')->first();

            if ($existing && in_array($existing->status, ['baru', 'dikerjakan'], true)) {
                $existing->update(collect($r)->only(['judul', 'penyebab', 'langkah', 'prioritas'])->all());
                continue;
            }

            // Sudah selesai/diabaikan: jangan munculkan lagi dalam 30 hari
            if ($existing && $existing->updated_at->gt(now()->subDays(30))) {
                continue;
            }

            $biz->recommendations()->create($r + ['status' => 'baru']);
        }
    }

    private function rule(string $kode, string $prioritas, string $judul, string $penyebab, string $langkah): array
    {
        return [
            'kode_aturan' => $kode, 'prioritas' => $prioritas,
            'judul' => $judul, 'penyebab' => $penyebab, 'langkah' => $langkah,
        ];
    }
}
