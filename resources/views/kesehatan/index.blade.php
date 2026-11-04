@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Kesehatan usaha · Usaha Scope')

@section('content')
<h1 class="text-2xl font-bold text-ink">Kesehatan usaha</h1>
<p class="mt-1 text-sm text-slate-500">Dihitung dari data 30 hari terakhir dan dibandingkan dengan 30 hari sebelumnya.</p>

@if (! $health['ada_data'])
    <div class="panel mt-6 py-12 text-center">
        <p class="font-semibold text-ink">Skor belum bisa dihitung</p>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Catat penjualan dalam 30 hari terakhir terlebih dulu. Isi juga pengeluaran supaya hasilnya akurat.</p>
        <a href="{{ route('transaksi.create') }}" class="btn mt-5">Catat penjualan</a>
    </div>
@else
    <section class="mt-6 grid gap-4 lg:grid-cols-[22rem_1fr]">
        <div class="panel flex flex-col items-center text-center">
            @include('partials.ring', ['skor' => $health['total']])
            <p class="mt-3 text-xl font-bold text-ink">{{ $health['label'] }}</p>
            <p class="mt-1 text-sm text-slate-500">Sehat mulai 75, cukup 50–74, di bawah 50 perlu perhatian.</p>
            <p class="mt-3 text-xs text-slate-500">Kelengkapan data: {{ $health['kelengkapan'] }}%</p>
            @if ($health['metrics']['org_skor'] !== null)
                <p class="mt-1 text-xs text-slate-500">Termasuk skor organisasi {{ $health['metrics']['org_skor'] }}/100 (bobot 15%)</p>
            @endif
        </div>

        <div class="panel">
            <h2 class="font-bold text-ink">Skor per bagian</h2>
            <div class="mt-4 space-y-4">
                @foreach ($health['dimensi'] as $d)
                    @php $c = $d['skor'] >= 75 ? 'bg-emerald-600' : ($d['skor'] >= 50 ? 'bg-amber-500' : 'bg-red-600'); @endphp
                    <div>
                        <div class="flex items-baseline justify-between text-sm">
                            <span class="font-medium text-ink">{{ $d['label'] }} <span class="font-normal text-slate-400">· bobot {{ $d['bobot'] }}%</span></span>
                            <span class="font-semibold tabular-nums">{{ $d['skor'] }}</span>
                        </div>
                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-100" role="progressbar" aria-valuenow="{{ $d['skor'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $d['label'] }}">
                            <div class="h-full rounded-full {{ $c }}" style="width: {{ $d['skor'] }}%"></div>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $d['info'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="panel">
            <h2 class="font-bold text-ink">Profil kekuatan usaha</h2>
            <div class="mt-3 h-72"><canvas id="cRadar" role="img" aria-label="Grafik radar skor per bagian"></canvas></div>
        </div>
        <div class="panel">
            <h2 class="font-bold text-ink">Riwayat skor</h2>
            @if ($history->count() > 1)
                <div class="mt-3 h-72"><canvas id="cRiwayat" role="img" aria-label="Riwayat skor kesehatan"></canvas></div>
            @else
                <p class="mt-4 text-sm text-slate-500">Riwayat mulai terlihat setelah skor tersimpan di lebih dari satu hari. Buka halaman ini secara berkala.</p>
            @endif
        </div>
    </section>
@endif

@php $survei = $biz->surveys()->latest('id')->first(); @endphp
<section class="panel mt-6 flex flex-wrap items-center justify-between gap-4">
    <div class="max-w-2xl">
        <h2 class="font-bold text-ink">Kuesioner kesehatan organisasi</h2>
        @if ($survei)
            <p class="mt-1 text-sm text-slate-600">Hasil terakhir: <strong>{{ number_format($survei->total_skor, 1, ',', '.') }} / 30</strong> ({{ $survei->label }}), diisi {{ $survei->created_at->locale('id')->diffForHumans() }}.</p>
        @else
            <p class="mt-1 text-sm text-slate-600">24 pernyataan di 6 faktor (sumber daya, kepemimpinan, lingkungan kerja, nilai organisasi, stabilitas, kinerja). Hasilnya diprediksi lewat n8n.</p>
        @endif
    </div>
    <div class="flex gap-2">
        @if ($survei)<a class="btn-line" href="{{ route('kuesioner.hasil') }}">Lihat hasil</a>@endif
        <a class="btn" href="{{ route('kuesioner') }}">{{ $survei ? 'Isi ulang' : 'Mulai mengisi' }}</a>
    </div>
</section>

<section class="panel mt-6">
    <h2 class="font-bold text-ink">Checklist kesiapan usaha</h2>
    <p class="mt-1 text-sm text-slate-500">Jawab jujur, tidak ada nilai benar atau salah. Hasilnya ikut memengaruhi skor dan rekomendasi (misalnya soal legalitas).</p>
    <form method="POST" action="{{ route('kesehatan.kuesioner') }}" class="mt-4">
        @csrf
        <div class="divide-y divide-slate-100">
            @foreach ($questions as $key => $text)
                <fieldset class="flex flex-wrap items-center justify-between gap-2 py-3">
                    <legend class="sr-only">{{ $text }}</legend>
                    <span class="text-sm text-slate-700" aria-hidden="true">{{ $text }}</span>
                    <span class="flex gap-4 text-sm">
                        <label class="flex items-center gap-1.5"><input type="radio" name="jawaban[{{ $key }}]" value="1" @checked(($answers[$key] ?? null) === true)> Ya</label>
                        <label class="flex items-center gap-1.5"><input type="radio" name="jawaban[{{ $key }}]" value="0" @checked(($answers[$key] ?? null) === false)> Belum</label>
                    </span>
                </fieldset>
            @endforeach
        </div>
        <button class="btn mt-4">Simpan jawaban</button>
    </form>
</section>

@if ($health['ada_data'])
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
        new Chart(document.getElementById('cRadar'), {
            type: 'radar',
            data: { labels: @json(collect($health['dimensi'])->pluck('label')->values()),
                datasets: [{ label: 'Skor', data: @json(collect($health['dimensi'])->pluck('skor')->values()),
                    borderColor: '#0F766E', backgroundColor: 'rgba(15,118,110,.18)', pointBackgroundColor: '#0F766E', borderWidth: 2 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { r: { min: 0, max: 100, ticks: { stepSize: 25, backdropColor: 'transparent' } } } },
        });
        @if ($history->count() > 1)
        new Chart(document.getElementById('cRiwayat'), {
            type: 'line',
            data: { labels: @json($history->map(fn ($h) => $h->periode->locale('id')->translatedFormat('j M'))->values()),
                datasets: [{ label: 'Skor', data: @json($history->pluck('skor_total')->values()), borderColor: '#14213D', backgroundColor: 'rgba(20,33,61,.08)', fill: true, tension: .25, borderWidth: 2 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
                scales: { y: { min: 0, max: 100 }, x: { ticks: { maxTicksLimit: 8 } } } },
        });
        @endif
    </script>
    @endpush
@endif
@endsection
