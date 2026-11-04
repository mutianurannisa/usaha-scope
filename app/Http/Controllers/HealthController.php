<?php

namespace App\Http\Controllers;

use App\Services\HealthScoreService;
use App\Services\RecommendationService;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function index(Request $request, HealthScoreService $h, RecommendationService $r)
    {
        $biz = $request->user()->business;

        $health = $h->compute($biz);
        $h->save($biz, $health);
        $r->sync($biz, $health);

        $history = $biz->healthScores()->orderBy('periode')->limit(60)->get(['periode', 'skor_total']);
        $questions = config('umkm.kuesioner');
        $answers = $biz->assessment?->jawaban ?? [];

        return view('kesehatan.index', compact('biz', 'health', 'history', 'questions', 'answers'));
    }

    public function assessment(Request $request)
    {
        $biz = $request->user()->business;
        $questions = array_keys(config('umkm.kuesioner'));

        $answers = [];
        foreach ($questions as $q) {
            $answers[$q] = $request->input("jawaban.$q") === '1';
        }
        $skor = (int) round(count(array_filter($answers)) / count($questions) * 100);

        $biz->assessment()->updateOrCreate([], ['jawaban' => $answers, 'skor' => $skor]);

        return redirect()->route('kesehatan')->with('ok', 'Kuesioner tersimpan. Skor organisasi: ' . $skor . '/100.');
    }
}
