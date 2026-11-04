<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use App\Services\HealthScoreService;
use App\Services\RecommendationService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, AnalyticsService $a, HealthScoreService $h, RecommendationService $r)
    {
        $biz = $request->user()->business;
        $p = $a->range($request);

        $cur = $a->summary($biz, $p['from'], $p['to']);
        $prev = $a->summary($biz, $p['prevFrom'], $p['prevTo']);
        $trend = $a->trend($biz, $p['from'], $p['to']);
        $items = $a->items($biz, $p['from'], $p['to']);
        $expense = $a->expenseBreakdown($biz, $p['from'], $p['to']);

        $top = $items->sortByDesc('omzet')->take(5)->values();
        $lowMargin = $items->where('omzet', '>', 0)->sortBy('margin')->take(3)->values();

        $thisMonth = $a->summary($biz, Carbon::today()->startOfMonth(), Carbon::today());
        $lastMonthStart = Carbon::today()->subMonthNoOverflow()->startOfMonth();
        $lastMonth = $a->summary($biz, $lastMonthStart, $lastMonthStart->copy()->endOfMonth());

        $health = $h->compute($biz);
        $h->save($biz, $health);
        $r->sync($biz, $health);

        $recs = $biz->recommendations()
            ->whereIn('status', ['baru', 'dikerjakan'])
            ->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")
            ->limit(3)->get();

        $chart = [
            'labels' => $trend['labels'], 'omzet' => $trend['omzet'], 'laba' => $trend['laba'],
            'biaya' => $expense,
            'top' => ['labels' => $top->pluck('nama'), 'values' => $top->pluck('omzet')],
            'bulan' => [
                'labels' => ['Bulan lalu', 'Bulan ini'],
                'omzet' => [$lastMonth['omzet'], $thisMonth['omzet']],
                'laba' => [$lastMonth['laba_bersih'], $thisMonth['laba_bersih']],
            ],
        ];

        return view('dashboard.index', compact('biz', 'p', 'cur', 'prev', 'health', 'recs', 'top', 'lowMargin', 'chart'));
    }
}
