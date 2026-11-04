@php
    $d = \App\Support\Fmt::delta($cur, $prev);
    $baik = $d ? (($inverse ?? false) ? ! $d['naik'] : $d['naik']) : null;
@endphp
<div class="border-slate-200 px-5 py-4 sm:[&:nth-child(odd)]:border-r sm:[&:nth-child(-n+2)]:border-b">
    <p class="text-sm text-slate-500">{{ $label }}</p>
    <p class="mt-1 text-2xl font-bold tabular-nums text-ink">{{ $value }}</p>
    @if ($d)
        <p class="mt-1 text-xs font-medium {{ $baik ? 'text-emerald-700' : 'text-red-700' }}">
            <span aria-hidden="true">{{ $d['naik'] ? '▲' : '▼' }}</span>
            {{ \App\Support\Fmt::pct(abs($d['pct']), 0) }} {{ $d['naik'] ? 'naik' : 'turun' }} dari periode sebelumnya
        </p>
    @else
        <p class="mt-1 text-xs text-slate-400">Belum ada periode pembanding</p>
    @endif
</div>
