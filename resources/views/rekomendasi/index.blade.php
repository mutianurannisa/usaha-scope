@extends('layouts.app')
@section('title', 'Rekomendasi · Usaha Scope')

@section('content')
@php
    $tabs = ['aktif' => 'Perlu dikerjakan', 'selesai' => 'Selesai', 'abaikan' => 'Diabaikan'];
    $badge = ['tinggi' => 'bg-red-100 text-red-800', 'sedang' => 'bg-amber-100 text-amber-800', 'rendah' => 'bg-slate-100 text-slate-700'];
    $status = ['baru' => 'Baru', 'dikerjakan' => 'Sedang dikerjakan', 'selesai' => 'Selesai', 'abaikan' => 'Diabaikan'];
@endphp

<h1 class="text-2xl font-bold text-ink">Rekomendasi pengembangan usaha</h1>
<p class="mt-1 text-sm text-slate-500">Saran disusun otomatis dari data penjualan, biaya, dan kuesionermu. Kerjakan yang prioritas tinggi lebih dulu.</p>

<nav class="mt-5 flex gap-1 rounded-lg border border-slate-200 bg-white p-1 sm:inline-flex" aria-label="Filter status">
    @foreach ($tabs as $k => $l)
        <a href="{{ route('rekomendasi', ['status' => $k]) }}" @if($tab === $k) aria-current="true" @endif
           class="flex-1 rounded-md px-4 py-1.5 text-center text-sm font-medium {{ $tab === $k ? 'bg-ink text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ $l }}</a>
    @endforeach
</nav>

<div class="mt-5 space-y-4">
    @forelse ($rows as $r)
        <article class="panel">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <h2 class="font-bold text-ink">{{ $r->judul }}</h2>
                <span class="flex gap-2 text-xs font-medium">
                    <span class="rounded px-2 py-0.5 {{ $badge[$r->prioritas] }}">Prioritas {{ $r->prioritas }}</span>
                    <span class="rounded bg-slate-100 px-2 py-0.5 text-slate-700">{{ $status[$r->status] }}</span>
                </span>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div><dt class="font-semibold text-slate-700">Kenapa muncul</dt><dd class="text-slate-600">{{ $r->penyebab }}</dd></div>
                <div><dt class="font-semibold text-slate-700">Yang bisa dilakukan</dt><dd class="text-slate-600">{{ $r->langkah }}</dd></div>
            </dl>
            <form method="POST" action="{{ route('rekomendasi.update', $r->id) }}" class="mt-4 flex flex-wrap gap-2">
                @csrf @method('PATCH')
                @if ($r->status === 'baru')
                    <button name="status" value="dikerjakan" class="btn">Mulai kerjakan</button>
                    <button name="status" value="abaikan" class="btn-line">Abaikan</button>
                @elseif ($r->status === 'dikerjakan')
                    <button name="status" value="selesai" class="btn">Tandai selesai</button>
                    <button name="status" value="abaikan" class="btn-line">Abaikan</button>
                @else
                    <button name="status" value="baru" class="btn-line">Buka lagi</button>
                @endif
            </form>
        </article>
    @empty
        <div class="panel py-10 text-center text-sm text-slate-500">
            @if ($tab === 'aktif') Belum ada rekomendasi aktif. Terus catat penjualan dan pengeluaran, saran baru muncul otomatis saat ada yang perlu dibenahi.
            @else Belum ada rekomendasi di daftar ini. @endif
        </div>
    @endforelse
</div>
@endsection
