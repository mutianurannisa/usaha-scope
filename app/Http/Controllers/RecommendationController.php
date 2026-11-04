<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $biz = $request->user()->business;
        $tab = $request->query('status', 'aktif');

        $q = $biz->recommendations()->orderByRaw("FIELD(prioritas, 'tinggi', 'sedang', 'rendah')")->latest('id');
        match ($tab) {
            'selesai' => $q->where('status', 'selesai'),
            'abaikan' => $q->where('status', 'abaikan'),
            default => $q->whereIn('status', ['baru', 'dikerjakan']),
        };

        return view('rekomendasi.index', ['rows' => $q->get(), 'tab' => $tab]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['baru', 'dikerjakan', 'selesai', 'abaikan'])],
        ]);

        $request->user()->business->recommendations()->findOrFail($id)->update($data);

        return back()->with('ok', 'Status rekomendasi diperbarui.');
    }
}
