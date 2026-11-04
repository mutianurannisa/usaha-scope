<?php

namespace App\Services;

use App\Models\Business;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Menghitung skor faktor dari jawaban kuesioner, lalu meminta prediksi status ke n8n (webhook).
 * Jika n8n tidak tersedia, dipakai perhitungan lokal dengan aturan yang sama persis.
 */
class SurveyService
{
    public const STATUS = [
        'SANGAT_SEHAT' => ['label' => 'Best Practice', 'warna' => '#10b981',
            'rekomendasi' => 'Pertahankan kinerja! Jadikan usaha ini sebagai contoh bagi UMKM lain.'],
        'SEHAT' => ['label' => 'Perlu Perhatian', 'warna' => '#f59e0b',
            'rekomendasi' => 'Kinerja sudah baik. Tingkatkan faktor yang masih di bawah rata-rata.'],
        'CUKUP_SEHAT' => ['label' => 'Perlu Intervensi', 'warna' => '#ef4444',
            'rekomendasi' => 'Perlu perbaikan signifikan pada 1-2 faktor kesehatan organisasi.'],
        'KURANG_SEHAT' => ['label' => 'Prioritas Intervensi', 'warna' => '#b91c1c',
            'rekomendasi' => 'Prioritas intervensi! Segera konsultasi dengan pendamping UMKM.'],
    ];

    /** Rata-rata jawaban per faktor (1 desimal). */
    public function hitungFaktor(array $jawaban): array
    {
        $out = [];
        foreach (config('kesehatan.faktor') as $key => $f) {
            $nilai = array_map(fn ($q) => (int) $jawaban[$q], array_keys($f['pertanyaan']));
            $out[$key] = round(array_sum($nilai) / count($nilai), 1);
        }

        return $out;
    }

    public function statusDariTotal(float $total): string
    {
        return match (true) {
            $total >= 25 => 'SANGAT_SEHAT',
            $total >= 19 => 'SEHAT',
            $total >= 13 => 'CUKUP_SEHAT',
            default => 'KURANG_SEHAT',
        };
    }

    public function lokal(string $idUmkm, array $faktor): array
    {
        $total = round(array_sum($faktor), 1);
        $status = $this->statusDariTotal($total);
        $s = self::STATUS[$status];

        return [
            'id_umkm' => $idUmkm, 'total_skor' => $total, 'status' => $status,
            'label' => $s['label'], 'rekomendasi' => $s['rekomendasi'], 'warna' => $s['warna'],
            'detail_per_faktor' => $faktor,
        ];
    }

    /** @return array{hasil: array, sumber: string, catatan: ?string} */
    public function prediksi(Business $biz, array $faktor): array
    {
        $id = sprintf('UMKM%03d', $biz->id);
        $url = config('n8n.url');
        $catatan = null;

        if (! $url) {
            $catatan = 'Alamat webhook n8n belum diatur (N8N_WEBHOOK_URL), jadi dipakai perhitungan lokal.';
        } else {
            try {
                $res = Http::timeout(config('n8n.timeout'))
                    ->acceptJson()
                    ->withHeaders(['X-API-Key' => (string) config('n8n.secret')])
                    ->post($url, ['id_umkm' => $id, 'nama_usaha' => $biz->nama, 'jenis_usaha' => $biz->jenis_usaha] + $faktor);

                $json = $res->json();
                Log::info('Respons n8n terbaru', [
                    'status' => $res->status(),
                    'body' => $res->body(),
                ]);
                $d = is_array($json) ? ($json['data'] ?? null) : null;

                if ($res->successful() && ($json['success'] ?? false) === true
                    && is_array($d) && isset($d['total_skor'], $d['status']) && isset(self::STATUS[$d['status']])) {
                    $s = self::STATUS[$d['status']];

                    return [
                        'hasil' => [
                            'id_umkm' => $id,
                            'total_skor' => round((float) $d['total_skor'], 1),
                            'status' => $d['status'],
                            'label' => $d['label'] ?? $s['label'],
                            'rekomendasi' => $d['rekomendasi'] ?? $s['rekomendasi'],
                            'warna' => $d['warna'] ?? $s['warna'],
                            'detail_per_faktor' => $faktor,
                        ],
                        'sumber' => 'n8n',
                        'catatan' => null,
                    ];
                }

                $detail = is_array($json) && ! empty($json['errors']) ? $json['errors'][0] : 'HTTP ' . $res->status();
                $catatan = 'n8n membalas, tetapi hasilnya tidak bisa dipakai (' . $detail . '). Dipakai perhitungan lokal.';
            } catch (\Throwable $e) {
                Log::warning('Webhook n8n gagal: ' . $e->getMessage());
                $catatan = 'n8n tidak bisa dihubungi, jadi dipakai perhitungan lokal.';
            }
        }

        return ['hasil' => $this->lokal($id, $faktor), 'sumber' => 'lokal', 'catatan' => $catatan];
    }
}
