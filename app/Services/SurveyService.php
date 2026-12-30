<?php

namespace App\Services;

use App\Models\Business;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SurveyService
{
    public const STATUS = [
        'SANGAT_SEHAT' => [
            'label' => 'Best Practice',
            'warna' => '#10b981',
            'rekomendasi' => 'Pertahankan kinerja! Jadikan usaha ini sebagai contoh bagi UMKM lain.',
        ],

        'SEHAT' => [
            'label' => 'Perlu Perhatian',
            'warna' => '#f59e0b',
            'rekomendasi' => 'Kinerja sudah baik. Tingkatkan faktor yang masih di bawah rata-rata.',
        ],

        'CUKUP_SEHAT' => [
            'label' => 'Perlu Intervensi',
            'warna' => '#ef4444',
            'rekomendasi' => 'Perlu perbaikan signifikan pada 1-2 faktor kesehatan organisasi.',
        ],

        'KURANG_SEHAT' => [
            'label' => 'Prioritas Intervensi',
            'warna' => '#b91c1c',
            'rekomendasi' => 'Prioritas intervensi! Segera konsultasi dengan pendamping UMKM.',
        ],
    ];

    /**
     * Menghitung rata-rata jawaban setiap faktor.
     */
    public function hitungFaktor(array $jawaban): array
    {
        $out = [];

        foreach (config('kesehatan.faktor') as $key => $f) {
            $nilai = array_map(
                fn ($q) => (int) $jawaban[$q],
                array_keys($f['pertanyaan'])
            );

            $out[$key] = round(
                array_sum($nilai) / count($nilai),
                1
            );
        }

        return $out;
    }

    /**
     * Menentukan status berdasarkan total skor.
     */
    public function statusDariTotal(float $total): string
    {
        return match (true) {
            $total >= 25 => 'SANGAT_SEHAT',
            $total >= 19 => 'SEHAT',
            $total >= 13 => 'CUKUP_SEHAT',
            default => 'KURANG_SEHAT',
        };
    }

    /**
     * Perhitungan lokal sebagai fallback.
     */
    public function lokal(string $idUmkm, array $faktor): array
    {
        $total = round(array_sum($faktor), 1);
        $status = $this->statusDariTotal($total);
        $s = self::STATUS[$status];

        return [
            'id_umkm' => $idUmkm,
            'total_skor' => $total,
            'status' => $status,
            'label' => $s['label'],
            'rekomendasi' => $s['rekomendasi'],
            'warna' => $s['warna'],
            'detail_per_faktor' => $faktor,
        ];
    }

    /**
     * Mengirim data kuesioner ke n8n Cloud.
     *
     * Jika n8n gagal, sistem otomatis menggunakan perhitungan lokal.
     *
     * @return array{hasil: array, sumber: string, catatan: ?string}
     */
    public function prediksi(Business $biz, array $faktor): array
    {
        $id = sprintf('UMKM%03d', $biz->id);

        // Mengambil konfigurasi dari config/n8n.php
        $url = config('n8n.url');
        $secret = config('n8n.secret', '');
        $timeout = (int) config('n8n.timeout', 8);

        $catatan = null;

        // Periksa URL webhook.
        if (empty($url)) {
            $catatan = 'URL webhook n8n Cloud belum dikonfigurasi. Digunakan perhitungan lokal.';
        } else {
            try {
                // Mengirim data ke n8n Cloud.
                $request = Http::timeout($timeout)
                    ->acceptJson();

                if (!empty($secret)) {
                    $request->withHeaders([
                        'X-API-Key' => $secret,
                    ]);
                }

                $res = $request->post($url, [
                    'id_umkm' => $id,
                    'nama_usaha' => $biz->nama,
                    'jenis_usaha' => $biz->jenis_usaha,
                ] + $faktor);

                $json = $res->json();

                // Catat respons n8n untuk debugging.
                Log::info('Respons n8n Cloud - Prediksi', [
                    'url' => $url,
                    'status' => $res->status(),
                    'body' => $res->body(),
                ]);

                // Ambil data hasil prediksi.
                $d = is_array($json)
                    ? ($json['data'] ?? null)
                    : null;

                // Validasi respons n8n.
                if (
                    $res->successful()
                    && is_array($json)
                    && ($json['success'] ?? false) === true
                    && is_array($d)
                    && isset($d['total_skor'], $d['status'])
                    && isset(self::STATUS[$d['status']])
                ) {
                    $s = self::STATUS[$d['status']];

                    return [
                        'hasil' => [
                            'id_umkm' => $id,
                            'total_skor' => round(
                                (float) $d['total_skor'],
                                1
                            ),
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

                // Respons tidak sesuai format yang diharapkan.
                $detail = is_array($json) && !empty($json['errors'])
                    ? $json['errors'][0]
                    : 'HTTP ' . $res->status();

                $catatan = 'n8n membalas, tetapi hasilnya tidak sesuai format (' .
                    $detail . '). Digunakan perhitungan lokal.';

                Log::warning('Respons n8n Cloud tidak sesuai format.', [
                    'status' => $res->status(),
                    'body' => $res->body(),
                ]);

            } catch (\Throwable $e) {

                // Catat kegagalan koneksi.
                Log::error('Webhook n8n Cloud gagal.', [
                    'message' => $e->getMessage(),
                    'url' => $url,
                ]);

                $catatan = 'n8n Cloud tidak bisa dihubungi. Digunakan perhitungan lokal.';
            }
        }

        // Fallback jika n8n gagal.
        return [
            'hasil' => $this->lokal($id, $faktor),
            'sumber' => 'lokal',
            'catatan' => $catatan,
        ];
    }
}
