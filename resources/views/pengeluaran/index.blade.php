@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Pengeluaran · Usaha Scope')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-ink">Pengeluaran</h1>
        <p class="text-sm text-slate-500">Total pada daftar ini: <strong class="text-ink">{{ Fmt::rp($jumlah) }}</strong></p>
    </div>
    <a href="{{ route('pengeluaran.create') }}" class="btn">Catat pengeluaran</a>
</div>

<form method="GET" class="panel mt-5 grid gap-3 sm:grid-cols-4">
    <div><label class="lbl" for="dari">Dari</label><input class="inp" id="dari" type="date" name="dari" value="{{ request('dari') }}"></div>
    <div><label class="lbl" for="sampai">Sampai</label><input class="inp" id="sampai" type="date" name="sampai" value="{{ request('sampai') }}"></div>
    <div>
        <label class="lbl" for="kategori">Kategori</label>
        <select class="inp" id="kategori" name="kategori">
            <option value="">Semua</option>
            @foreach (config('umkm.kategori_biaya') as $k => $l)<option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $l }}</option>@endforeach
        </select>
    </div>
    <div class="flex items-end gap-2"><button class="btn-line">Terapkan</button><a class="text-sm text-slate-500 underline" href="{{ route('pengeluaran.index') }}">Reset</a></div>
</form>

<div class="panel mt-4 overflow-x-auto p-0">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-slate-50"><tr><th class="th">Tanggal</th><th class="th">Kategori</th><th class="th">Catatan</th><th class="th text-right">Jumlah</th><th class="th"><span class="sr-only">Aksi</span></th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $e)
                <tr>
                    <td class="td whitespace-nowrap">{{ Fmt::tgl($e->tanggal) }}</td>
                    <td class="td">{{ config('umkm.kategori_biaya.' . $e->kategori, $e->kategori) }}</td>
                    <td class="td text-slate-500">{{ $e->catatan }}</td>
                    <td class="td text-right font-semibold tabular-nums">{{ Fmt::rp($e->jumlah) }}</td>
                    <td class="td whitespace-nowrap text-right">
                        <a class="text-brand underline" href="{{ route('pengeluaran.edit', $e->id) }}">Ubah</a>
                        <form class="ml-3 inline" method="POST" action="{{ route('pengeluaran.destroy', $e->id) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="td py-10 text-center text-slate-500">Belum ada pengeluaran. <a class="font-semibold text-brand underline" href="{{ route('pengeluaran.create') }}">Catat pengeluaran</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rows->links() }}</div>
@endsection
