<?php

namespace App\Http\Controllers;

use App\Services\HasilEmailService;
use App\Services\SurveyService;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function create(Request $request)
    {
        $biz = $request->user()->business;
        $prefill = $biz->surveys()->latest('id')->first()?->jawaban ?? [];

        return view('kuesioner.form', [
            'faktor' => config('kesehatan.faktor'),
            'skala' => config('kesehatan.skala'),
            'prefill' => $prefill,
        ]);
    }

    public function store(Request $request, SurveyService $svc, HasilEmailService $mail)
    {
        $biz = $request->user()->business;

        $rules = [];
        foreach (config('kesehatan.faktor') as $f) {
            foreach (array_keys($f['pertanyaan']) as $qk) {
                $rules["jawaban.$qk"] = ['required', 'integer', 'between:1,5'];
            }
        }

        $data = $request->validate($rules, [
            'jawaban.*.required' => 'Pertanyaan ini belum dijawab.',
            'jawaban.*.integer' => 'Pilih salah satu nilai 1 sampai 5.',
            'jawaban.*.between' => 'Pilih salah satu nilai 1 sampai 5.',
        ]);

        $jawaban = $data['jawaban'];
        $faktor = $svc->hitungFaktor($jawaban);
        $p = $svc->prediksi($biz, $faktor);
        $h = $p['hasil'];

        $survei = $biz->surveys()->create([
            'jawaban' => $jawaban,
            'skor_faktor' => $faktor,
            'total_skor' => $h['total_skor'],
            'skor100' => (int) round(($h['total_skor'] - 6) / 24 * 100),
            'status' => $h['status'],
            'label' => $h['label'],
            'rekomendasi' => $h['rekomendasi'],
            'sumber' => $p['sumber'],
            'catatan' => $p['catatan'],
        ]);

        $flash = ['ok' => 'Kuesioner tersimpan dan hasilnya sudah dihitung.'];

        if ($request->boolean('kirim_email')) {
            $r = $mail->kirim($survei, $biz, $request->user()->email, config('kesehatan.email_salinan'));
            if ($r['ok']) {
                $flash['ok'] .= ' ' . $r['pesan'];
            } else {
                $flash['warn'] = $r['pesan'];
            }
        }

        return redirect()->route('kuesioner.hasil')->with($flash);
    }

    /** Kirim manual hasil kuesioner ke alamat email yang diketik pengguna. */
    public function kirim(Request $request, $id, HasilEmailService $mail)
    {
        $biz = $request->user()->business;
        $data = $request->validate(['email' => ['required', 'email', 'max:150']], [
            'email.required' => 'Isi alamat email tujuan.',
            'email.email' => 'Format email belum benar.',
        ]);

        $survei = $biz->surveys()->findOrFail($id);
        $r = $mail->kirim($survei, $biz, $data['email']);

        return back()->with($r['ok'] ? 'ok' : 'warn', $r['pesan']);
    }

    public function hasil(Request $request)
    {
        $biz = $request->user()->business;
        $latest = $biz->surveys()->latest('id')->first();

        if (! $latest) {
            return redirect()->route('kuesioner');
        }

        return view('kuesioner.hasil', [
            's' => $latest,
            'riwayat' => $biz->surveys()->latest('id')->limit(10)->get(),
            'faktor' => config('kesehatan.faktor'),
            'status' => SurveyService::STATUS,
        ]);
    }
}
