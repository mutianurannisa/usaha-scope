@extends('layouts.app')
@section('title', 'Kuesioner kesehatan organisasi · UMKM Insight')

@section('content')
@php $total = collect($faktor)->sum(fn ($f) => count($f['pertanyaan'])); @endphp

<h1 class="text-2xl font-bold text-ink">Kuesioner kesehatan organisasi</h1>
<p class="mt-1 max-w-2xl text-sm text-slate-600">{{ $total }} pernyataan dalam {{ count($faktor) }} bagian, sekitar 5 menit. Jawab sesuai kondisi usahamu saat ini, bukan kondisi yang diharapkan. Tidak ada jawaban benar atau salah.</p>

<div class="panel mt-5 text-sm text-slate-600">
    <p class="font-semibold text-ink">Cara menjawab</p>
    <p class="mt-1">Pilih angka <strong>1 sampai 5</strong> untuk tiap pernyataan:
        @foreach ($skala as $n => $l) <span class="whitespace-nowrap"><strong class="text-ink">{{ $n }}</strong> = {{ $l }}{{ $n < 5 ? ',' : '' }}</span> @endforeach
    </p>
    <p class="mt-2">Hasilnya dikirim ke sistem prediksi (n8n) untuk menentukan status kesehatan organisasi usahamu.</p>
</div>

<div class="sticky top-0 z-10 -mx-4 mt-4 border-b border-slate-200 bg-sand/95 px-4 py-3 backdrop-blur sm:-mx-8 sm:px-8 lg:mx-0 lg:rounded-md lg:border">
    <div class="flex items-center justify-between text-sm">
        <span class="font-medium text-ink">Terjawab <span id="done">0</span> dari {{ $total }}</span>
        <span id="pct" class="tabular-nums text-slate-500">0%</span>
    </div>
    <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-label="Kemajuan pengisian" aria-valuemin="0" aria-valuemax="{{ $total }}" aria-valuenow="0" id="bar-wrap">
        <div id="bar" class="h-full rounded-full bg-brand transition-all" style="width: 0%"></div>
    </div>
</div>

<form method="POST" action="{{ route('kuesioner.store') }}" id="form-survey" class="mt-5 space-y-5">
    @csrf
    @foreach ($faktor as $fk => $f)
        <section class="panel">
            <p class="text-sm font-bold text-brand">Bagian {{ $loop->iteration }} dari {{ count($faktor) }}</p>
            <h2 class="text-lg font-bold text-ink">{{ $f['label'] }}</h2>
            <p class="text-sm text-slate-500">{{ $f['deskripsi'] }}</p>

            <div class="mt-3 divide-y divide-slate-100">
                @foreach ($f['pertanyaan'] as $qk => $teks)
                    <fieldset class="py-4">
                        <legend class="text-sm leading-relaxed text-slate-800">{{ $loop->iteration }}. {{ $teks }}</legend>
                        <div class="mt-3 grid max-w-xl grid-cols-5 gap-2">
                            @foreach ($skala as $n => $l)
                                <label class="cursor-pointer text-center">
                                    <input type="radio" class="peer sr-only" name="jawaban[{{ $qk }}]" value="{{ $n }}" required
                                           @checked((string) old("jawaban.$qk", $prefill[$qk] ?? '') === (string) $n)>
                                    <span class="block rounded-md border border-slate-300 bg-white py-2 text-sm font-semibold text-slate-600 hover:border-brand peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2" title="{{ $l }}">{{ $n }}</span>
                                    <span class="mt-1 hidden text-[11px] leading-tight text-slate-500 sm:block">{{ $l }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error("jawaban.$qk")<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </fieldset>
                @endforeach
            </div>
        </section>
    @endforeach

    <div class="panel">
        <input type="hidden" name="kirim_email" value="0">
        <label class="flex items-start gap-3 text-sm text-slate-700">
            <input type="checkbox" name="kirim_email" value="1" class="mt-0.5 rounded border-slate-300" @checked(old('kirim_email', '1') == '1')>
            <span>Kirim hasilnya ke email saya (<strong>{{ auth()->user()->email }}</strong>)</span>
        </label>
    </div>

    <div class="flex items-center gap-3">
        <button class="btn px-6 py-3">Kirim dan lihat hasil</button>
        <a class="btn-line" href="{{ route('kesehatan') }}">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    const total = {{ $total }};
    const form = document.getElementById('form-survey');
    function hitung() {
        const done = new Set([...form.querySelectorAll('input[type=radio]:checked')].map(r => r.name)).size;
        const pct = Math.round(done / total * 100);
        document.getElementById('done').textContent = done;
        document.getElementById('pct').textContent = pct + '%';
        document.getElementById('bar').style.width = pct + '%';
        document.getElementById('bar-wrap').setAttribute('aria-valuenow', done);
    }
    form.addEventListener('change', hitung);
    hitung();
</script>
@endpush
@endsection
