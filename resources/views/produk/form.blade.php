@extends('layouts.app')
@section('title', ($item ? 'Ubah' : 'Tambah') . ' produk · Usaha Scope')

@section('content')
<h1 class="text-2xl font-bold text-ink">{{ $item ? 'Ubah produk' : 'Tambah produk' }}</h1>

<form method="POST" action="{{ $item ? route('produk.update', $item->id) : route('produk.store') }}" class="panel mt-5 max-w-xl space-y-4">
    @csrf
    @if ($item) @method('PUT') @endif
    <div>
        <label class="lbl" for="nama">Nama produk</label>
        <input class="inp" id="nama" name="nama" value="{{ old('nama', $item?->nama) }}" required>
        @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="kategori">Kategori <span class="font-normal text-slate-400">(opsional)</span></label>
        <input class="inp" id="kategori" name="kategori" value="{{ old('kategori', $item?->kategori) }}">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="lbl" for="harga_jual">Harga jual (Rp)</label>
            <input class="inp" id="harga_jual" type="number" min="0" name="harga_jual" value="{{ old('harga_jual', $item?->harga_jual) }}" required>
            @error('harga_jual')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lbl" for="hpp">HPP / modal per item (Rp)</label>
            <input class="inp" id="hpp" type="number" min="0" name="hpp" value="{{ old('hpp', $item?->hpp ?? 0) }}">
            @error('hpp')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <input type="hidden" name="aktif" value="0">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="aktif" value="1" class="rounded border-slate-300" @checked(old('aktif', $item?->aktif ?? true))> Produk ini masih dijual</label>
    <div class="flex gap-3"><button class="btn">Simpan</button><a class="btn-line" href="{{ route('produk.index') }}">Batal</a></div>
</form>
@endsection
