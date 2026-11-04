@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Produk · Usaha Scope')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-ink">Produk</h1>
        <p class="text-sm text-slate-500">Isi harga jual dan HPP sekali, lalu catat penjualan tinggal pilih produk.</p>
    </div>
    <a href="{{ route('produk.create') }}" class="btn">Tambah produk</a>
</div>

<div class="panel mt-5 overflow-x-auto p-0">
    <table class="min-w-full divide-y divide-slate-100">
        <thead class="bg-slate-50"><tr><th class="th">Produk</th><th class="th">Kategori</th><th class="th text-right">Harga jual</th><th class="th text-right">HPP</th><th class="th text-right">Margin</th><th class="th">Status</th><th class="th"><span class="sr-only">Aksi</span></th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($rows as $p)
                <tr>
                    <td class="td font-medium">{{ $p->nama }}</td>
                    <td class="td text-slate-500">{{ $p->kategori }}</td>
                    <td class="td text-right tabular-nums">{{ Fmt::rp($p->harga_jual) }}</td>
                    <td class="td text-right tabular-nums">{{ Fmt::rp($p->hpp) }}</td>
                    <td class="td text-right tabular-nums {{ $p->margin() < 0.2 ? 'text-red-700' : '' }}">{{ Fmt::pct($p->margin(), 0) }}</td>
                    <td class="td">{{ $p->aktif ? 'Dijual' : 'Nonaktif' }}</td>
                    <td class="td whitespace-nowrap text-right">
                        <a class="text-brand underline" href="{{ route('produk.edit', $p->id) }}">Ubah</a>
                        <form class="ml-3 inline" method="POST" action="{{ route('produk.destroy', $p->id) }}" onsubmit="return confirm('Hapus produk ini? Riwayat penjualannya tetap tersimpan.')">@csrf @method('DELETE')<button class="text-red-700 underline">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada produk. <a class="font-semibold text-brand underline" href="{{ route('produk.create') }}">Tambah produk pertama</a></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rows->links() }}</div>
@endsection
