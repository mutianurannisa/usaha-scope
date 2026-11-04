<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function data(Request $request): array
    {
        $d = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'harga_jual' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'hpp' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
        ]);
        $d['hpp'] = $d['hpp'] ?? 0;
        $d['aktif'] = $request->boolean('aktif');

        return $d;
    }

    public function index(Request $request)
    {
        $rows = $request->user()->business->products()->orderBy('nama')->paginate(20);

        return view('produk.index', compact('rows'));
    }

    public function create()
    {
        return view('produk.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $request->user()->business->products()->create($this->data($request));

        return redirect()->route('produk.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Request $request, $id)
    {
        return view('produk.form', ['item' => $request->user()->business->products()->findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $request->user()->business->products()->findOrFail($id)->update($this->data($request));

        return redirect()->route('produk.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->business->products()->findOrFail($id)->delete();

        return back()->with('ok', 'Produk dihapus. Riwayat penjualannya tetap tersimpan.');
    }
}
