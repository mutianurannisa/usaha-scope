@php
    $s = max(0, min(100, (int) $skor));
    $c = 2 * M_PI * 54;
    $off = $c * (1 - $s / 100);
    $col = $s >= 75 ? '#059669' : ($s >= 50 ? '#D98E04' : '#DC2626');
@endphp
<div class="relative h-36 w-36 shrink-0">
    <svg viewBox="0 0 140 140" class="h-36 w-36 -rotate-90" role="img" aria-label="Skor kesehatan usaha {{ $s }} dari 100">
        <circle cx="70" cy="70" r="54" fill="none" stroke="#E2E8F0" stroke-width="12"/>
        <circle cx="70" cy="70" r="54" fill="none" stroke="{{ $col }}" stroke-width="12" stroke-linecap="round"
                stroke-dasharray="{{ round($c, 2) }}" stroke-dashoffset="{{ round($off, 2) }}"/>
    </svg>
    <div class="absolute inset-0 grid place-content-center text-center">
        <span class="text-4xl font-extrabold leading-none tabular-nums text-ink">{{ $s }}</span>
        <span class="mt-1 text-xs text-slate-500">dari 100</span>
    </div>
</div>
