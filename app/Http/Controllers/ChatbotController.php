<?php

namespace App\Http\Controllers;

use App\Services\ChatContextService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatbotController extends Controller
{
    private const MAX_ATTEMPTS = 3;
    private const CONNECT_TIMEOUT = 5;
    private const REQUEST_TIMEOUT = 25;
    private const RETRY_DELAYS = [1000, 2000];
    private const RETRYABLE_STATUS = [500, 502, 503, 504];

    public function reply(
        Request $request,
        ChatContextService $context
    ): JsonResponse {

        // 1. Validasi pesan.
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:10'],
            'messages.*.role' => ['required', 'string', 'in:user,model'],
            'messages.*.text' => ['required', 'string', 'max:2000'],
        ]);

        $messages = $validated['messages'];

        if (end($messages)['role'] !== 'user') {
            return response()->json([
                'message' => 'Pesan terakhir harus berasal dari Anda.',
            ], 422);
        }

        // 2. Konfigurasi Gemini.
        $apiKey = config('services.gemini.api_key');

        $model = config(
            'services.gemini.model',
            'gemini-3.8-flash'
        );

        if (!is_string($apiKey) || trim($apiKey) === '') {
            Log::error('Konfigurasi API key Gemini tidak ditemukan.');

            return response()->json([
                'message' => 'Chatbot belum dikonfigurasi. Silakan hubungi administrator.',
            ], 503);
        }

        if (!is_string($model) || trim($model) === '') {
            Log::error('Konfigurasi model Gemini tidak valid.');

            return response()->json([
                'message' => 'Konfigurasi model chatbot belum valid.',
            ], 503);
        }

        // 3. Susun konteks data usaha.
        try {
            $business = $request->user()->business;

            if (!$business) {
                return response()->json([
                    'message' => 'Data usaha belum ditemukan. Lengkapi profil usaha terlebih dahulu.',
                ], 422);
            }

            $systemInstruction = $context->instruksi()
                . "\n\n"
                . $context->untuk($business);

        } catch (Throwable $exception) {

            Log::error('Gagal menyusun konteks chatbot.', [
                'exception' => $exception->getMessage(),
                'user_id' => $request->user()->id,
            ]);

            return response()->json([
                'message' => 'Data usaha belum dapat diproses. Silakan coba lagi.',
            ], 500);
        }

        // 4. Siapkan URL dan payload Gemini.
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
            . rawurlencode(trim($model))
            . ':generateContent';

        $payload = [
            'systemInstruction' => [
                'parts' => [
                    [
                        'text' => $systemInstruction,
                    ],
                ],
            ],

            'contents' => array_map(
                fn (array $message) => [
                    'role' => $message['role'],
                    'parts' => [
                        [
                            'text' => $message['text'],
                        ],
                    ],
                ],
                $messages
            ),

            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 1024,
            ],
        ];

        // 5. Request Gemini dengan retry otomatis.
        $response = null;
        $lastConnectionException = null;

        for (
            $attempt = 1;
            $attempt <= self::MAX_ATTEMPTS;
            $attempt++
        ) {

            // Reset respons pada setiap percobaan.
            $response = null;

            $startedAt = microtime(true);

            try {

                $response = Http::acceptJson()
                    ->withHeaders([
                        'x-goog-api-key' => trim($apiKey),
                    ])
                    ->connectTimeout(self::CONNECT_TIMEOUT)
                    ->timeout(self::REQUEST_TIMEOUT)
                    ->post($url, $payload);

                $duration = round(
                    microtime(true) - $startedAt,
                    2
                );

                // Jika berhasil.
                if ($response->successful()) {

                    Log::info('Gemini berhasil memberikan respons.', [
                        'model' => $model,
                        'attempt' => $attempt,
                        'duration_seconds' => $duration,
                        'status' => $response->status(),
                    ]);

                    break;
                }

                $status = $response->status();

                // Catat kegagalan.
                Log::warning('Gemini mengembalikan respons gagal.', [
                    'model' => $model,
                    'attempt' => $attempt,
                    'max_attempts' => self::MAX_ATTEMPTS,
                    'duration_seconds' => $duration,
                    'status' => $status,
                    'provider_status' => $response->json('error.status'),
                    'provider_code' => $response->json('error.code'),
                ]);

                // Retry hanya untuk gangguan sementara.
                if (
                    in_array($status, self::RETRYABLE_STATUS, true)
                    && $attempt < self::MAX_ATTEMPTS
                ) {

                    $delay = self::RETRY_DELAYS[$attempt - 1];

                    Log::notice('Mencoba ulang permintaan Gemini.', [
                        'attempt' => $attempt,
                        'next_attempt' => $attempt + 1,
                        'delay_ms' => $delay,
                        'status' => $status,
                    ]);

                    usleep($delay * 1000);

                    continue;
                }

                break;

            } catch (ConnectionException $exception) {

                $lastConnectionException = $exception;

                $duration = round(
                    microtime(true) - $startedAt,
                    2
                );

                Log::warning('Koneksi ke Gemini gagal.', [
                    'model' => $model,
                    'attempt' => $attempt,
                    'max_attempts' => self::MAX_ATTEMPTS,
                    'duration_seconds' => $duration,
                    'exception' => $exception->getMessage(),
                ]);

                if ($attempt < self::MAX_ATTEMPTS) {

                    $delay = self::RETRY_DELAYS[$attempt - 1];

                    Log::notice('Mengulang koneksi ke Gemini.', [
                        'attempt' => $attempt,
                        'next_attempt' => $attempt + 1,
                        'delay_ms' => $delay,
                    ]);

                    usleep($delay * 1000);

                    continue;
                }
            }
        }

        // 6. Periksa hasil akhir koneksi.
        if ($response === null) {

            Log::error('Seluruh percobaan koneksi Gemini gagal.', [
                'model' => $model,
                'attempts' => self::MAX_ATTEMPTS,
                'last_exception' => $lastConnectionException
                    ? $lastConnectionException->getMessage()
                    : null,
            ]);

            return response()->json([
                'message' => 'Tidak dapat terhubung ke layanan chatbot. Periksa koneksi dan coba lagi beberapa saat.',
            ], 502);
        }

        // 7. Tangani respons gagal dari Gemini.
        if (!$response->successful()) {

            $status = $response->status();

            $message = match ($status) {
                400 => 'Permintaan chatbot tidak dapat diproses. Coba ubah pertanyaan Anda.',
                401, 403 => 'Akses Gemini ditolak. Periksa konfigurasi API key.',
                404 => 'Model Gemini tidak ditemukan. Periksa konfigurasi GEMINI_MODEL.',
                429 => 'Batas penggunaan Gemini tercapai. Silakan coba lagi nanti.',
                500, 502, 504 => 'Layanan Gemini sedang mengalami gangguan. Silakan coba lagi beberapa saat.',
                503 => 'Layanan Gemini sedang tidak tersedia. Coba lagi dalam beberapa menit.',
                default => 'Layanan chatbot sedang bermasalah. Silakan coba lagi.',
            };

            return response()->json([
                'message' => $message,
            ], 502);
        }

        // 8. Ambil jawaban Gemini.
        $parts = $response->json(
            'candidates.0.content.parts',
            []
        );

        if (!is_array($parts)) {
            $parts = [];
        }

        $answer = collect($parts)
            ->pluck('text')
            ->filter(
                fn ($text) =>
                    is_string($text) && trim($text) !== ''
            )
            ->implode("\n");

        // 9. Periksa jawaban kosong.
        if (trim($answer) === '') {

            $finishReason = $response->json(
                'candidates.0.finishReason'
            );

            $blockReason = $response->json(
                'promptFeedback.blockReason'
            );

            Log::warning('Gemini tidak mengembalikan teks jawaban.', [
                'model' => $model,
                'finish_reason' => $finishReason,
                'block_reason' => $blockReason,
            ]);

            if ($blockReason || $finishReason === 'SAFETY') {
                return response()->json([
                    'message' => 'Pertanyaan tidak dapat diproses karena terkena pembatasan keamanan. Silakan ubah pertanyaan Anda.',
                ], 422);
            }

            return response()->json([
                'message' => 'Chatbot belum dapat membuat jawaban. Silakan coba kirim ulang pertanyaan Anda.',
            ], 502);
        }

        // 10. Kirim jawaban ke frontend.
        return response()->json([
            'reply' => trim($answer),
        ]);
    }
}
