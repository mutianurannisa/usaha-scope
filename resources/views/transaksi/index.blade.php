@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Penjualan · Usaha Scope')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-ink">Penjualan</h1>
        <p class="text-sm text-slate-500">Total pada daftar ini: <strong class="text-ink">{{ Fmt::rp($jumlah) }}</strong></p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn">Catat penjualan</a>
</div>

<form method="GET" class="panel mt-5 grid gap-3 sm:grid-cols-4">
    <div><label class="lbl" for="dari">Dari</label><input class="inp" id="dari" type="date" name="dari" value="{{ request('dari') }}"></div>
    <div><label class="lbl" for="sampai">Sampai</label><input class="inp" id="sampai" type="date" name="sampai" value="{{ request('sampai') }}"></div>
    <div><label class="lbl" for="q">Nama item</label><input class="inp" id="q" name="q" value="{{ request('q') }}" placeholder="Cari item"></div>
    <div class="flex items-end gap-2"><button class="btn-line">Terapkan</button><a class="text-sm text-slate-500 underline" href="{{ route('transaksi.index') }}">Reset</a></div>
</form>

<div class="panel mt-4 overflow-x-auto p-0">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-slate-50"><tr>
            <th class="th">Tanggal</th><th class="th">Item</th><th class="th text-right">Jumlah</th><th class="th text-right">Harga</th><th class="th text-right">Total</th><th class="th">Bayar</th><th class="th"><span class="sr-only">Aksi</span></th>
        </tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $t)
                <tr>
                    <td class="td whitespace-nowrap">{{ Fmt::tgl($t->tanggal) }}</td>
                    <td class="td">{{ $t->nama_item }}@if($t->catatan)<span class="block text-xs text-slate-400">{{ $t->catatan }}</span>@endif</td>
                    <td class="td text-right tabular-nums">{{ $t->qty }}</td>
                    <td class="td text-right tabular-nums">{{ Fmt::rp($t->harga_satuan) }}</td>
                    <td class="td text-right font-semibold tabular-nums">{{ Fmt::rp($t->total) }}</td>
                    <td class="td">{{ config('umkm.metode_bayar.' . $t->metode_bayar, $t->metode_bayar) }}</td>
                    <td class="td whitespace-nowrap text-right">
                        <a class="text-brand underline" href="{{ route('transaksi.edit', $t->id) }}">Ubah</a>
                        <form class="ml-3 inline" method="POST" action="{{ route('transaksi.destroy', $t->id) }}" onsubmit="return confirm('Hapus penjualan ini?')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada penjualan yang cocok. <a class="font-semibold text-brand underline" href="{{ route('transaksi.create') }}">Catat penjualan</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rows->links() }}</div>
@endsection
