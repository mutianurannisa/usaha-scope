<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_the_business_question_to_gemini_and_returns_the_answer(): void
    {
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Coba buat promo paket hemat.']]],
                ]],
            ]),
        ]);

        $user = $this->createUser();
        $business = Business::create([
            'user_id' => $user->id,
            'nama' => 'Kedai Contoh',
            'jenis_usaha' => 'kuliner',
            'kota' => 'Bandung',
        ]);
        $business->surveys()->create([
            'jawaban' => ['sd1' => 3],
            'skor_faktor' => ['sumber_daya' => 3.2, 'kinerja' => 2.8],
            'total_skor' => 18.5,
            'skor100' => 52,
            'status' => 'CUKUP_SEHAT',
            'label' => 'Perlu Intervensi',
            'rekomendasi' => 'Perkuat pencatatan mingguan.',
            'sumber' => 'lokal',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.reply'), [
            'messages' => [
                ['role' => 'user', 'text' => 'Bagaimana meningkatkan penjualan?'],
            ],
        ]);

        $response->assertOk()->assertExactJson(['reply' => 'Coba buat promo paket hemat.']);
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-gemini-key')
            && str_contains($request->url(), 'gemini-2.5-flash:generateContent')
            && $request['contents'][0]['parts'][0]['text'] === 'Bagaimana meningkatkan penjualan?'
            && str_contains($request['systemInstruction']['parts'][0]['text'], 'Kedai Contoh')
            && str_contains($request['systemInstruction']['parts'][0]['text'], 'Total skor: 18,5 dari 30')
            && str_contains($request['systemInstruction']['parts'][0]['text'], 'Sumber daya: 3,2')
            && str_contains($request['systemInstruction']['parts'][0]['text'], 'Perkuat pencatatan mingguan.'));
    }

    public function test_it_returns_a_clear_error_when_the_api_key_is_not_configured(): void
    {
        config(['services.gemini.api_key' => null]);
        Http::fake();

        $user = $this->createUser();
        Business::create([
            'user_id' => $user->id,
            'nama' => 'Kedai Contoh',
            'jenis_usaha' => 'kuliner',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.reply'), [
            'messages' => [['role' => 'user', 'text' => 'Minta saran usaha']],
        ]);

        $response->assertStatus(503)
            ->assertJsonPath('message', 'Chatbot belum dikonfigurasi. Tambahkan GEMINI_API_KEY pada konfigurasi server.');
        Http::assertNothingSent();
    }

    public function test_it_explains_when_the_gemini_quota_has_been_reached(): void
    {
        config(['services.gemini.api_key' => 'test-gemini-key']);
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['status' => 'RESOURCE_EXHAUSTED', 'code' => 429],
            ], 429),
        ]);

        $user = $this->createUser();
        Business::create([
            'user_id' => $user->id,
            'nama' => 'Kedai Contoh',
            'jenis_usaha' => 'kuliner',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.reply'), [
            'messages' => [['role' => 'user', 'text' => 'Minta saran usaha']],
        ]);

        $response->assertStatus(502)
            ->assertJsonPath('message', 'Kuota atau batas penggunaan Gemini tercapai. Coba lagi nanti atau periksa kuota API.');
    }

    public function test_it_explains_when_gemini_is_temporarily_unavailable(): void
    {
        config([
            'services.gemini.api_key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['status' => 'UNAVAILABLE', 'code' => 503],
            ], 503),
        ]);

        $user = $this->createUser();
        Business::create([
            'user_id' => $user->id,
            'nama' => 'Kedai Contoh',
            'jenis_usaha' => 'kuliner',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.reply'), [
            'messages' => [['role' => 'user', 'text' => 'Minta saran usaha']],
        ]);

        $response->assertStatus(502)
            ->assertJsonPath('message', 'Layanan Gemini sedang tidak tersedia. Coba lagi dalam beberapa menit.');
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Chatbot Tester',
            'email' => 'chatbot-'.uniqid().'@example.test',
            'password' => 'password',
        ]);
    }
}
