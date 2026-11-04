@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Ringkasan · Usaha Scope')

@section('content')
@php
    $ada = $cur['transaksi'] > 0 || $health['ada_data'];
    $opts = ['7' => '7 hari', '30' => '30 hari', '90' => '90 hari', 'bulan' => 'Bulan ini'];
    $kalimat = [
        'Sehat' => 'Usahamu dalam kondisi sehat. Pertahankan, lalu cari peluang untuk tumbuh.',
        'Cukup' => 'Usahamu berjalan cukup baik, tapi masih ada bagian yang bisa diperkuat.',
        'Perlu perhatian' => 'Ada bagian penting yang perlu segera dibenahi. Mulai dari rekomendasi di bawah.',
    ];
    $lemah = $health['ada_data'] ? collect($health['dimensi'])->sortBy('skor')->first() : null;
@endphp

<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-ink">Ringkasan usaha</h1>
        <p class="text-sm text-slate-500">{{ Fmt::tgl($p['from']) }} – {{ Fmt::tgl($p['to']) }}</p>
    </div>
    <div class="flex flex-wrap items-end gap-3">
        <nav aria-label="Pilih periode" class="flex gap-1 rounded-lg border border-slate-200 bg-white p-1">
            @foreach ($opts as $k => $l)
                <a href="{{ route('dashboard', ['range' => $k]) }}" @if((string)$k === $p['key']) aria-current="true" @endif
                   class="rounded-md px-3 py-1.5 text-sm font-medium {{ (string)$k === $p['key'] ? 'bg-ink text-white' : 'text-slate-600 hover:bg-slate-100' }}">{{ $l }}</a>
            @endforeach
        </nav>
        <form method="GET" action="{{ route('dashboard') }}" class="flex items-end gap-2">
            <input type="hidden" name="range" value="kustom">
            <div><label class="sr-only" for="from">Dari</label><input class="inp py-1.5" id="from" type="date" name="from" value="{{ $p['from']->toDateString() }}" max="{{ now()->toDateString() }}"></div>
            <div><label class="sr-only" for="to">Sampai</label><input class="inp py-1.5" id="to" type="date" name="to" value="{{ $p['to']->toDateString() }}" max="{{ now()->toDateString() }}"></div>
            <button class="btn-line">Terapkan</button>
        </form>
    </div>
</div>

@if (! $ada)
    <div class="panel py-14 text-center">
        <h2 class="text-lg font-bold text-ink">Belum ada data penjualan</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Catat penjualan pertamamu dan dashboard ini langsung terisi: omzet, laba, grafik, dan skor kesehatan usaha.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a class="btn" href="{{ route('transaksi.create') }}">Catat penjualan</a>
            <a class="btn-line" href="{{ route('produk.create') }}">Tambah produk dulu</a>
        </div>
    </div>
@else
    {{-- Skor kesehatan + KPI --}}
    <section class="grid gap-4 lg:grid-cols-[22rem_1fr]">
        <div class="panel flex items-center gap-5">
            @include('partials.ring', ['skor' => $health['total']])
            <div>
                <p class="text-sm text-slate-500">Kesehatan usaha</p>
                <p class="text-xl font-bold text-ink">{{ $health['label'] }}</p>
                @if ($health['ada_data'])
                    <p class="mt-2 text-sm text-slate-600">{{ $kalimat[$health['label']] }}</p>
                    @if ($lemah)<p class="mt-2 text-xs text-slate-500">Paling lemah: {{ $lemah['label'] }} ({{ $lemah['skor'] }}/100)</p>@endif
                    <a class="mt-3 inline-block text-sm font-semibold text-brand underline" href="{{ route('kesehatan') }}">Lihat rinciannya</a>
                @else
                    <p class="mt-2 text-sm text-slate-600">Skor muncul setelah ada penjualan dalam 30 hari terakhir.</p>
                @endif
            </div>
        </div>

        <div class="panel grid p-0 sm:grid-cols-2">
            @include('partials.kpi', ['label' => 'Omzet', 'value' => Fmt::rp($cur['omzet']), 'cur' => $cur['omzet'], 'prev' => $prev['omzet']])
            @include('partials.kpi', ['label' => 'Total biaya (HPP + pengeluaran)', 'value' => Fmt::rp($cur['total_biaya']), 'cur' => $cur['total_biaya'], 'prev' => $prev['total_biaya'], 'inverse' => true])
            @include('partials.kpi', ['label' => 'Laba bersih · margin ' . Fmt::pct($cur['margin']), 'value' => Fmt::rp($cur['laba_bersih']), 'cur' => $cur['laba_bersih'], 'prev' => $prev['laba_bersih']])
            @include('partials.kpi', ['label' => 'Transaksi · rata-rata ' . Fmt::rp($cur['rata_rata']), 'value' => number_format($cur['transaksi'], 0, ',', '.'), 'cur' => $cur['transaksi'], 'prev' => $prev['transaksi']])
        </div>
    </section>
    @if ($health['ada_data'] && $health['kelengkapan'] < 60)
        <p class="mt-3 rounded-md bg-amber-50 px-4 py-2 text-sm text-amber-900">Kelengkapan data baru {{ $health['kelengkapan'] }}%. Catat penjualan dan pengeluaran lebih rutin agar skor lebih akurat.</p>
    @endif

    {{-- Grafik --}}
    <section class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="panel lg:col-span-2">
            <h2 class="font-bold text-ink">Tren omzet dan laba bersih</h2>
            <div class="mt-3 h-64"><canvas id="cTrend" aria-label="Grafik tren omzet dan laba bersih" role="img"></canvas></div>
        </div>
        <div class="panel">
            <h2 class="font-bold text-ink">Ke mana uang keluar</h2>
            @if (count($chart['biaya']['values']))
                <div class="mt-3 h-64"><canvas id="cBiaya" aria-label="Komposisi pengeluaran" role="img"></canvas></div>
            @else
                <p class="mt-6 text-sm text-slate-500">Belum ada pengeluaran di periode ini. <a class="font-semibold text-brand underline" href="{{ route('pengeluaran.create') }}">Catat pengeluaran</a></p>
            @endif
        </div>
        <div class="panel lg:col-span-2">
            <h2 class="font-bold text-ink">Produk terlaris (omzet)</h2>
            <div class="mt-3 h-56"><canvas id="cTop" aria-label="Produk terlaris" role="img"></canvas></div>
        </div>
        <div class="panel">
            <h2 class="font-bold text-ink">Bulan ini vs bulan lalu</h2>
            <div class="mt-3 h-56"><canvas id="cBulan" aria-label="Perbandingan bulan ini dan bulan lalu" role="img"></canvas></div>
        </div>
    </section>

    {{-- Margin terendah + rekomendasi --}}
    <section class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="panel">
            <h2 class="font-bold text-ink">Produk dengan margin terendah</h2>
            @forelse ($lowMargin as $it)
                <div class="mt-3 flex items-center justify-between border-b border-slate-100 pb-2 text-sm last:border-0">
                    <span>{{ $it['nama'] }}</span>
                    <span class="tabular-nums text-slate-600">{{ Fmt::pct($it['margin'], 0) }} · laba {{ Fmt::rp($it['laba']) }}</span>
                </div>
            @empty
                <p class="mt-3 text-sm text-slate-500">Belum ada data.</p>
            @endforelse
            <p class="mt-3 text-xs text-slate-500">Margin = laba kotor dibagi omzet. Isi HPP di data produk supaya angka ini akurat.</p>
        </div>

        <div class="panel">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-ink">Yang sebaiknya dikerjakan</h2>
                <a class="text-sm font-semibold text-brand underline" href="{{ route('rekomendasi') }}">Semua rekomendasi</a>
            </div>
            @forelse ($recs as $r)
                @php $badge = ['tinggi' => 'bg-red-100 text-red-800', 'sedang' => 'bg-amber-100 text-amber-800', 'rendah' => 'bg-slate-100 text-slate-700'][$r->prioritas]; @endphp
                <div class="mt-3 border-b border-slate-100 pb-3 last:border-0">
                    <p class="text-sm font-semibold text-ink">{{ $r->judul }} <span class="ml-1 rounded px-1.5 py-0.5 text-xs font-medium {{ $badge }}">Prioritas {{ $r->prioritas }}</span></p>
                    <p class="mt-1 text-sm text-slate-600">{{ $r->langkah }}</p>
                </div>
            @empty
                <p class="mt-3 text-sm text-slate-500">Belum ada rekomendasi. Terus catat data supaya saran makin tepat.</p>
            @endforelse
        </div>
    </section>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const D = @json($chart);
        const nf = new Intl.NumberFormat('id-ID');
        const rp = v => (v < 0 ? '-Rp ' : 'Rp ') + nf.format(Math.abs(v));
        const compact = v => new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(v);
        const teal = '#0F766E', amber = '#D98E04', ink = '#14213D';
        Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
        const tip = { callbacks: { label: c => (c.dataset.label ? c.dataset.label + ': ' : c.label + ': ') + rp(c.parsed.y ?? c.parsed.x ?? c.parsed) } };

        new Chart(document.getElementById('cTrend'), {
            type: 'line',
            data: { labels: D.labels, datasets: [
                { label: 'Omzet', data: D.omzet, borderColor: teal, backgroundColor: 'rgba(15,118,110,.10)', fill: true, tension: .3, pointRadius: 0, borderWidth: 2 },
                { label: 'Laba bersih', data: D.laba, borderColor: amber, borderDash: [6, 4], tension: .3, pointRadius: 0, borderWidth: 2 },
            ] },
            options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                plugins: { tooltip: tip, legend: { position: 'bottom' } },
                scales: { x: { ticks: { maxTicksLimit: 8 } }, y: { ticks: { callback: compact } } } },
        });

        if (document.getElementById('cBiaya')) {
            new Chart(document.getElementById('cBiaya'), {
                type: 'doughnut',
                data: { labels: D.biaya.labels, datasets: [{ data: D.biaya.values, backgroundColor: ['#0F766E', '#D98E04', '#14213D', '#6D8FA8', '#B4543A', '#7A9E7E', '#94A3B8'], borderWidth: 2 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '62%',
                    plugins: { legend: { position: 'bottom' }, tooltip: { callbacks: { label: c => c.label + ': ' + rp(c.parsed) } } } },
            });
        }

        new Chart(document.getElementById('cTop'), {
            type: 'bar',
            data: { labels: D.top.labels, datasets: [{ label: 'Omzet', data: D.top.values, backgroundColor: teal, borderRadius: 4 }] },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.x) } } },
                scales: { x: { ticks: { callback: compact } } } },
        });

        new Chart(document.getElementById('cBulan'), {
            type: 'bar',
            data: { labels: D.bulan.labels, datasets: [
                { label: 'Omzet', data: D.bulan.omzet, backgroundColor: teal, borderRadius: 4 },
                { label: 'Laba bersih', data: D.bulan.laba, backgroundColor: amber, borderRadius: 4 },
            ] },
            options: { responsive: true, maintainAspectRatio: false,
                plugins: { tooltip: tip, legend: { position: 'bottom' } },
                scales: { y: { ticks: { callback: compact } } } },
        });
    </script>
    @endpush
@endif
@endsection
