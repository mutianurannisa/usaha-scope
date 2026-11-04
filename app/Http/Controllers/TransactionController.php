<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    private function data(Request $request): array
    {
        $biz = $request->user()->business;

        $d = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where('business_id', $biz->id)],
            'nama_item' => ['required', 'string', 'max:120'],
            'qty' => ['required', 'integer', 'min:1', 'max:100000'],
            'harga_satuan' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'hpp_satuan' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'metode_bayar' => ['required', Rule::in(array_keys(config('umkm.metode_bayar')))],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $d['hpp_satuan'] = $d['hpp_satuan'] ?? 0;
        $d['total'] = $d['qty'] * $d['harga_satuan'];
        $d['hpp_total'] = $d['qty'] * $d['hpp_satuan'];

        return $d;
    }

    public function index(Request $request)
    {
        $biz = $request->user()->business;

        $q = $biz->transactions()->orderByDesc('tanggal')->orderByDesc('id');
        if ($request->filled('dari')) { $q->whereDate('tanggal', '>=', $request->query('dari')); }
        if ($request->filled('sampai')) { $q->whereDate('tanggal', '<=', $request->query('sampai')); }
        if ($request->filled('q')) { $q->where('nama_item', 'like', '%' . $request->query('q') . '%'); }

        $jumlah = (clone $q)->reorder()->sum('total');
        $rows = $q->paginate(20)->withQueryString();

        return view('transaksi.index', compact('rows', 'jumlah'));
    }

    public function create(Request $request)
    {
        return view('transaksi.form', [
            'item' => null,
            'products' => $request->user()->business->products()->where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->user()->business->transactions()->create($this->data($request));

        return redirect()->route('transaksi.index')->with('ok', 'Penjualan dicatat.');
    }

    public function edit(Request $request, $id)
    {
        $biz = $request->user()->business;

        return view('transaksi.form', [
            'item' => $biz->transactions()->findOrFail($id),
            'products' => $biz->products()->where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->user()->business->transactions()->findOrFail($id)->update($this->data($request));

        return redirect()->route('transaksi.index')->with('ok', 'Penjualan diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->business->transactions()->findOrFail($id)->delete();

        return back()->with('ok', 'Penjualan dihapus.');
    }
}
