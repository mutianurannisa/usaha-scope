@extends('layouts.base')

@section('body')
@php
    $biz = auth()->user()->business;
    $nav = [
        ['dashboard', 'Ringkasan', 'dashboard'],
        ['transaksi.index', 'Penjualan', 'transaksi.*'],
        ['pengeluaran.index', 'Pengeluaran', 'pengeluaran.*'],
        ['produk.index', 'Produk', 'produk.*'],
        ['kesehatan', 'Kesehatan usaha', 'kesehatan*'],
        ['kuesioner', 'Kuesioner', 'kuesioner*'],
        ['rekomendasi', 'Rekomendasi', 'rekomendasi*'],
        ['usaha.edit', 'Profil usaha', 'usaha.*'],
    ];
@endphp
<div class="min-h-screen lg:flex">
    <aside class="bg-ink text-slate-200 lg:fixed lg:inset-y-0 lg:flex lg:w-64 lg:flex-col">
        <div class="flex items-center justify-between px-4 py-3 lg:block lg:px-6 lg:py-6">
            <div>
                <p class="text-lg font-extrabold tracking-tight text-white">UMKM Insight</p>
                <p class="text-xs text-slate-400">{{ $biz->nama }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                @csrf
                <button class="text-sm text-slate-300 underline">Keluar</button>
            </form>
        </div>
        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 lg:flex-1 lg:flex-col lg:overflow-visible" aria-label="Menu utama">
            @foreach ($nav as [$route, $label, $pattern])
                @php $on = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if($on) aria-current="page" @endif
                   class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium {{ $on ? 'bg-brand text-white' : 'text-slate-300 hover:bg-white/10' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="hidden border-t border-white/10 p-4 lg:block">
            <p class="mb-2 truncate px-3 text-xs text-slate-400">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-md px-3 py-2 text-left text-sm text-slate-300 hover:bg-white/10">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="min-w-0 flex-1 p-4 sm:p-8 lg:ml-64">
        <div class="mx-auto max-w-6xl">
            @if (session('ok'))
                <div role="status" class="mb-4 rounded-md border border-brand/30 bg-brand-soft px-4 py-3 text-sm text-brand-dark">{{ session('ok') }}</div>
            @endif
            @if (session('warn'))
                <div role="alert" class="mb-4 rounded-md border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">{{ session('warn') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    Ada isian yang perlu diperbaiki. Cek pesan di bawah kolom yang bertanda merah.
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
@include('partials.chatbot')
@endsection
