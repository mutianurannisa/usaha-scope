<?php

namespace App\Services;

use App\Mail\HasilKuesionerMail;
use App\Models\Business;
use App\Models\OrgSurvey;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Mengirim hasil kuesioner lewat email.
 * - Jika N8N_EMAIL_WEBHOOK_URL diisi: website menyerahkan data ke n8n.
 * - Jika kosong: Laravel mengirim sendiri lewat SMTP.
 */
class HasilEmailService
{
    /** @return array{ok: bool, pesan: string} */
    public function kirim(
        OrgSurvey $survey,
        Business $biz,
        string $to,
        array $salinan = []
    ): array {
        $salinan = array_values(
            array_diff(array_filter($salinan), [$to])
        );

        return config('n8n.email_url')
            ? $this->lewatN8n($survey, $biz, $to, $salinan)
            : $this->lewatLaravel($survey, $biz, $to, $salinan);
    }

    /**
     * Mengirim hasil kuesioner ke webhook n8n.
     */
    private function lewatN8n(
        OrgSurvey $survey,
        Business $biz,
        string $to,
        array $salinan
    ): array {
        $faktor = config('kesehatan.faktor');
        $skala = config('kesehatan.skala');

        // Menyiapkan seluruh jawaban kuesioner beserta pertanyaannya.
        $jawabanDetail = collect($faktor)
            ->flatMap(function ($f, $key) use ($survey, $skala) {
                return collect($f['pertanyaan'])
                    ->map(function ($pertanyaan, $kode) use (
                        $f,
                        $survey,
                        $skala
                    ) {
                        $skor = (int) ($survey->jawaban[$kode] ?? 0);

                        return [
                            'faktor' => $f['label'],
                            'deskripsi_faktor' => $f['deskripsi'],
                            'kode_pertanyaan' => $kode,
                            'pertanyaan' => $pertanyaan,
                            'skor' => $skor,
                            'jawaban' => $skala[$skor] ?? 'Tidak diketahui',
                        ];
                    });
            })
            ->values()
            ->all();

        // Menyiapkan data hasil kuesioner untuk n8n.
        $payload = [
            'email_tujuan' => $to,
            'email_salinan' => $salinan,

            'id_umkm' => sprintf('UMKM%03d', $biz->id),
            'nama_usaha' => $biz->nama,

            'waktu' => $survey->created_at
                ->locale('id')
                ->translatedFormat('j F Y, H:i'),

            'total_skor' => $survey->total_skor,
            'status' => str_replace('_', ' ', $survey->status),
            'label' => $survey->label,
            'rekomendasi' => $survey->rekomendasi,

            'warna' => SurveyService::STATUS[$survey->status]['warna']
                ?? '#64748b',

            // Skor masing-masing faktor.
            'faktor' => collect($faktor)
                ->map(fn ($f, $k) => [
                    'label' => $f['label'],
                    'skor' => $survey->skor_faktor[$k] ?? 0,
                ])
                ->values()
                ->all(),

            // Seluruh 24 jawaban pengguna.
            'jawaban_kuesioner' => $jawabanDetail,

            // Saran berdasarkan faktor dengan skor di bawah 3,5.
            'saran' => collect($survey->skor_faktor)
                ->filter(fn ($v, $k) => $v < 3.5 && isset($faktor[$k]))
                ->map(fn ($v, $k) => [
                    'label' => $faktor[$k]['label'],
                    'skor' => $v,
                    'saran' => $faktor[$k]['saran'],
                ])
                ->values()
                ->all(),

            'url' => route('kuesioner.hasil'),
            'sumber' => $survey->sumber,
        ];

        try {
            $res = Http::timeout(config('n8n.timeout'))
                ->acceptJson()
                ->withHeaders([
                    'X-API-Key' => (string) config('n8n.secret'),
                ])
                ->post(config('n8n.email_url'), $payload);

            if (
                $res->successful()
                && $res->json('success') === true
            ) {
                return [
                    'ok' => true,
                    'pesan' => 'Permintaan kirim email ke ' . $to
                        . ' sudah diterima n8n. Cek inbox (dan folder Spam) beberapa saat lagi.',
                ];
            }

            Log::warning(
                'Webhook email n8n gagal: HTTP '
                . $res->status()
                . ' '
                . $res->body()
            );

            return [
                'ok' => false,
                'pesan' => 'n8n menolak permintaan kirim email (HTTP '
                    . $res->status()
                    . '). Periksa kata rahasia dan pastikan workflow email sudah di-Publish.',
            ];

        } catch (\Throwable $e) {
            Log::warning(
                'n8n tidak bisa dihubungi untuk kirim email: '
                . $e->getMessage()
            );

            return [
                'ok' => false,
                'pesan' => 'n8n tidak bisa dihubungi, jadi email belum terkirim. Pastikan n8n berjalan.',
            ];
        }
    }

    /**
     * Mengirim hasil kuesioner langsung melalui SMTP Laravel.
     */
    private function lewatLaravel(
        OrgSurvey $survey,
        Business $biz,
        string $to,
        array $salinan
    ): array {
        if (config('mail.default') === 'log') {
            return [
                'ok' => false,
                'pesan' => 'Email belum benar-benar terkirim: pengaturan email masih mode uji (MAIL_MAILER=log). Isi pengaturan MAIL_* di file .env agar email terkirim sungguhan.',
            ];
        }

        try {
            $pending = Mail::to($to);

            if ($salinan) {
                $pending->bcc($salinan);
            }

            $pending->send(
                new HasilKuesionerMail($survey, $biz)
            );

        } catch (\Throwable $e) {
            Log::warning(
                'Gagal mengirim email hasil kuesioner: '
                . $e->getMessage()
            );

            return [
                'ok' => false,
                'pesan' => 'Email gagal dikirim. Periksa pengaturan MAIL_* di file .env (detail ada di storage/logs/laravel.log).',
            ];
        }

        return [
            'ok' => true,
            'pesan' => 'Hasil dikirim ke ' . $to . '.'
                . ($salinan ? ' Salinan juga dikirim ke email tim.' : ''),
        ];
    }
}
