@extends('layouts.app')
@section('title', 'Hasil kesehatan organisasi · UMKM Insight')

@section('content')
@php
    $warna = $status[$s->status]['warna'] ?? '#64748b';
    $urut = collect($s->skor_faktor)->sort();
    $lemah = $urut->filter(fn ($v) => $v < 3.5);
    $bar = fn ($v) => $v >= 4 ? 'bg-emerald-600' : ($v >= 3 ? 'bg-amber-500' : 'bg-red-600');
    $nf = fn ($v) => number_format($v, 1, ',', '.');
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-ink">Hasil kesehatan organisasi</h1>
        <p class="text-sm text-slate-500">Diisi pada {{ $s->created_at->locale('id')->translatedFormat('j F Y, H:i') }}</p>
    </div>
    <a class="btn" href="{{ route('kuesioner') }}">Isi ulang kuesioner</a>
</div>

<section class="mt-6 grid gap-4 lg:grid-cols-[22rem_1fr]">
    <div class="panel" style="border-top: 4px solid {{ $warna }}">
        <p class="text-sm text-slate-500">Total skor</p>
        <p class="mt-1 text-5xl font-extrabold tabular-nums text-ink">{{ $nf($s->total_skor) }}<span class="text-xl font-semibold text-slate-400"> / 30</span></p>
        <p class="mt-3 inline-block rounded-md px-3 py-1 text-sm font-bold text-white" style="background: {{ $warna }}">{{ str_replace('_', ' ', $s->status) }}</p>
        <p class="mt-2 font-semibold text-ink">{{ $s->label }}</p>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $s->rekomendasi }}</p>
        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
            @if ($s->sumber === 'n8n') Status dihitung oleh <strong>n8n</strong> (webhook).
            @else Status dihitung oleh <strong>aplikasi (lokal)</strong>.@endif
            @if ($s->catatan) <span class="mt-1 block text-amber-800">{{ $s->catatan }}</span> @endif
        </p>
        <p class="mt-3 text-xs text-slate-500">Batas status: 25–30 Sangat sehat, 19–24 Sehat, 13–18 Cukup sehat, di bawah 13 Kurang sehat.</p>
    </div>

    <div class="panel">
        <h2 class="font-bold text-ink">Skor tiap faktor (1–5)</h2>
        <div class="mt-4 grid gap-6 md:grid-cols-2">
            <div class="space-y-4">
                @foreach ($faktor as $fk => $f)
                    @php $v = $s->skor_faktor[$fk] ?? 0; @endphp
                    <div>
                        <div class="flex items-baseline justify-between text-sm">
                            <span class="font-medium text-ink">{{ $f['label'] }}</span>
                            <span class="font-semibold tabular-nums">{{ $nf($v) }}</span>
                        </div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-label="{{ $f['label'] }}" aria-valuenow="{{ $v }}" aria-valuemin="1" aria-valuemax="5">
                            <div class="h-full rounded-full {{ $bar($v) }}" style="width: {{ $v / 5 * 100 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="h-64"><canvas id="cRadar" role="img" aria-label="Grafik radar skor 6 faktor"></canvas></div>
        </div>
    </div>
</section>

<section class="panel mt-6">
    <h2 class="font-bold text-ink">Kirim hasil lewat email</h2>
    <p class="mt-1 text-sm text-slate-600">Hasil di atas bisa dikirim ke email siapa pun.</p>
    <form method="POST" action="{{ route('kuesioner.kirim', $s->id) }}" class="mt-3 flex flex-wrap items-start gap-3">
        @csrf
        <div class="w-full max-w-sm">
            <label class="sr-only" for="email">Alamat email tujuan</label>
            <input class="inp" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="nama@email.com" required>
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <button class="btn">Kirim ke email</button>
    </form>
</section>

<section class="panel mt-6">
    <h2 class="font-bold text-ink">Yang perlu diperkuat</h2>
    @if ($lemah->isEmpty())
        <p class="mt-2 text-sm text-slate-600">Semua faktor bernilai 3,5 ke atas. Pertahankan, dan isi ulang kuesioner tiap 1–3 bulan untuk memantau perkembangannya.</p>
    @else
        <div class="mt-3 space-y-4">
            @foreach ($lemah as $fk => $v)
                <div class="border-l-4 {{ $v < 3 ? 'border-red-600' : 'border-amber-500' }} pl-4">
                    <p class="font-semibold text-ink">{{ $faktor[$fk]['label'] }} <span class="font-normal text-slate-500">· skor {{ $nf($v) }} dari 5</span></p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $faktor[$fk]['saran'] }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-4 text-xs text-slate-500">Faktor di bawah 3,0 juga muncul otomatis di halaman Rekomendasi.</p>
    @endif
</section>

<section class="panel mt-6 overflow-x-auto p-0">
    <h2 class="px-5 pt-5 font-bold text-ink">Riwayat pengisian</h2>
    <table class="mt-3 min-w-full divide-y divide-slate-100">
        <thead class="bg-slate-50"><tr><th class="th">Tanggal</th><th class="th text-right">Total</th><th class="th">Status</th><th class="th">Dihitung oleh</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($riwayat as $r)
                <tr>
                    <td class="td whitespace-nowrap">{{ $r->created_at->locale('id')->translatedFormat('j M Y, H:i') }}</td>
                    <td class="td text-right font-semibold tabular-nums">{{ $nf($r->total_skor) }} / 30</td>
                    <td class="td">{{ str_replace('_', ' ', $r->status) }} · {{ $r->label }}</td>
                    <td class="td">{{ $r->sumber === 'n8n' ? 'n8n' : 'Lokal' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
    new Chart(document.getElementById('cRadar'), {
        type: 'radar',
        data: { labels: @json(collect($faktor)->pluck('label')->values()),
            datasets: [{ label: 'Skor', data: @json(collect($faktor)->map(fn ($f, $k) => $s->skor_faktor[$k] ?? 0)->values()),
                borderColor: '#0F766E', backgroundColor: 'rgba(15,118,110,.18)', pointBackgroundColor: '#0F766E', borderWidth: 2 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
            scales: { r: { min: 0, max: 5, ticks: { stepSize: 1, backdropColor: 'transparent' } } } },
    });
</script>
@endpush
@endsection
