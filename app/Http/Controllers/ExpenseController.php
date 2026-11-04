<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    private function data(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'kategori' => ['required', Rule::in(array_keys(config('umkm.kategori_biaya')))],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);
    }

    public function index(Request $request)
    {
        $biz = $request->user()->business;

        $q = $biz->expenses()->orderByDesc('tanggal')->orderByDesc('id');
        if ($request->filled('dari')) { $q->whereDate('tanggal', '>=', $request->query('dari')); }
        if ($request->filled('sampai')) { $q->whereDate('tanggal', '<=', $request->query('sampai')); }
        if ($request->filled('kategori')) { $q->where('kategori', $request->query('kategori')); }

        $jumlah = (clone $q)->reorder()->sum('jumlah');
        $rows = $q->paginate(20)->withQueryString();

        return view('pengeluaran.index', compact('rows', 'jumlah'));
    }

    public function create()
    {
        return view('pengeluaran.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->user()->business->expenses()->create($this->data($request));

        return redirect()->route('pengeluaran.index')->with('ok', 'Pengeluaran dicatat.');
    }

    public function edit(Request $request, $id)
    {
        return view('pengeluaran.form', ['item' => $request->user()->business->expenses()->findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $request->user()->business->expenses()->findOrFail($id)->update($this->data($request));

        return redirect()->route('pengeluaran.index')->with('ok', 'Pengeluaran diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->business->expenses()->findOrFail($id)->delete();

        return back()->with('ok', 'Pengeluaran dihapus.');
    }
}
