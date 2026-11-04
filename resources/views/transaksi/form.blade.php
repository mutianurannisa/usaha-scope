@extends('layouts.app')
@section('title', ($item ? 'Ubah' : 'Catat') . ' penjualan · Usaha Scope')

@section('content')
<h1 class="text-2xl font-bold text-ink">{{ $item ? 'Ubah penjualan' : 'Catat penjualan' }}</h1>

<form method="POST" action="{{ $item ? route('transaksi.update', $item->id) : route('transaksi.store') }}" class="panel mt-5 max-w-2xl space-y-4">
    @csrf
    @if ($item) @method('PUT') @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="lbl" for="tanggal">Tanggal</label>
            <input class="inp" id="tanggal" type="date" name="tanggal" max="{{ now()->toDateString() }}" value="{{ old('tanggal', $item?->tanggal?->toDateString() ?? now()->toDateString()) }}" required>
            @error('tanggal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lbl" for="product">Pilih produk <span class="font-normal text-slate-400">(opsional)</span></label>
            <select class="inp" id="product" name="product_id">
                <option value="">Ketik manual</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" data-nama="{{ $p->nama }}" data-harga="{{ $p->harga_jual }}" data-hpp="{{ $p->hpp }}" @selected((string) old('product_id', $item?->product_id) === (string) $p->id)>{{ $p->nama }}</option>
                @endforeach
            </select>
            @error('product_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label class="lbl" for="nama_item">Nama item</label>
        <input class="inp" id="nama_item" name="nama_item" value="{{ old('nama_item', $item?->nama_item) }}" required>
        @error('nama_item')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label class="lbl" for="qty">Jumlah</label>
            <input class="inp" id="qty" type="number" min="1" name="qty" value="{{ old('qty', $item?->qty ?? 1) }}" required>
            @error('qty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lbl" for="harga_satuan">Harga satuan (Rp)</label>
            <input class="inp" id="harga_satuan" type="number" min="0" name="harga_satuan" value="{{ old('harga_satuan', $item?->harga_satuan) }}" required>
            @error('harga_satuan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lbl" for="hpp_satuan">HPP satuan (Rp)</label>
            <input class="inp" id="hpp_satuan" type="number" min="0" name="hpp_satuan" value="{{ old('hpp_satuan', $item?->hpp_satuan ?? 0) }}">
            @error('hpp_satuan')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <p class="-mt-2 text-xs text-slate-500">HPP = modal bahan/barang untuk satu item. Jangan hitung bahan yang sama dua kali: kalau HPP sudah diisi di sini, jangan catat lagi sebagai pengeluaran bahan baku.</p>

    <p class="rounded-md bg-slate-50 px-4 py-3 text-sm">Total penjualan: <strong id="total" class="tabular-nums text-ink">Rp 0</strong></p>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="lbl" for="metode_bayar">Dibayar lewat</label>
            <select class="inp" id="metode_bayar" name="metode_bayar">
                @foreach (config('umkm.metode_bayar') as $k => $l)
                    <option value="{{ $k }}" @selected(old('metode_bayar', $item?->metode_bayar ?? 'tunai') === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="lbl" for="catatan">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
            <input class="inp" id="catatan" name="catatan" maxlength="255" value="{{ old('catatan', $item?->catatan) }}">
        </div>
    </div>

    <div class="flex gap-3">
        <button class="btn">Simpan</button>
        <a class="btn-line" href="{{ route('transaksi.index') }}">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    const $ = id => document.getElementById(id);
    const hitung = () => { $('total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(($('qty').value || 0) * ($('harga_satuan').value || 0)); };
    $('product').addEventListener('change', e => {
        const o = e.target.selectedOptions[0];
        if (!o.value) return;
        $('nama_item').value = o.dataset.nama;
        $('harga_satuan').value = o.dataset.harga;
        $('hpp_satuan').value = o.dataset.hpp;
        hitung();
    });
    ['qty', 'harga_satuan'].forEach(id => $(id).addEventListener('input', hitung));
    hitung();
</script>
@endpush
@endsection
