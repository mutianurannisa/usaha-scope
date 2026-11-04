@extends('layouts.app')
@section('title', ($item ? 'Ubah' : 'Catat') . ' pengeluaran · Usaha Scope')

@section('content')
<h1 class="text-2xl font-bold text-ink">{{ $item ? 'Ubah pengeluaran' : 'Catat pengeluaran' }}</h1>

<form method="POST" action="{{ $item ? route('pengeluaran.update', $item->id) : route('pengeluaran.store') }}" class="panel mt-5 max-w-xl space-y-4">
    @csrf
    @if ($item) @method('PUT') @endif
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="lbl" for="tanggal">Tanggal</label>
            <input class="inp" id="tanggal" type="date" name="tanggal" max="{{ now()->toDateString() }}" value="{{ old('tanggal', $item?->tanggal?->toDateString() ?? now()->toDateString()) }}" required>
            @error('tanggal')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="lbl" for="kategori">Kategori</label>
            <select class="inp" id="kategori" name="kategori" required>
                @foreach (config('umkm.kategori_biaya') as $k => $l)
                    <option value="{{ $k }}" @selected(old('kategori', $item?->kategori) === $k)>{{ $l }}</option>
                @endforeach
            </select>
            @error('kategori')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="lbl" for="jumlah">Jumlah (Rp)</label>
        <input class="inp" id="jumlah" type="number" min="1" name="jumlah" value="{{ old('jumlah', $item?->jumlah) }}" required>
        @error('jumlah')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="catatan">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
        <input class="inp" id="catatan" name="catatan" maxlength="255" value="{{ old('catatan', $item?->catatan) }}">
    </div>
    <div class="flex gap-3"><button class="btn">Simpan</button><a class="btn-line" href="{{ route('pengeluaran.index') }}">Batal</a></div>
</form>
@endsection
