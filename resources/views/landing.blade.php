@extends('layouts.base')
@section('title', ' · Pahami bisnismu, tumbuhkan usahamu')

@section('body')
<style>html { scroll-behavior: smooth; } details > summary { list-style: none; } details > summary::-webkit-details-marker { display: none; }</style>

{{-- ============ Header ============ --}}
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/85 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
        <a href="{{ route('beranda') }}" class="text-lg font-extrabold tracking-tight text-ink">Usaha Scope</a>
        <nav class="hidden gap-7 text-sm font-medium text-slate-600 md:flex" aria-label="Menu halaman">
            <a class="hover:text-ink" href="#fitur">Fitur</a>
            <a class="hover:text-ink" href="#cara-kerja">Cara kerja</a>
            <a class="hover:text-ink" href="#skor">Skor kesehatan</a>
            <a class="hover:text-ink" href="#tanya">Tanya jawab</a>
        </nav>
        <div class="flex items-center gap-2">
            @auth
                <a class="btn" href="{{ route('dashboard') }}">Buka dashboard</a>
            @else
                <a class="btn-line" href="{{ route('login') }}">Masuk</a>
                <a class="btn hidden sm:inline-flex" href="{{ route('register') }}">Daftar gratis</a>
            @endauth
        </div>
    </div>
</header>

<main>
{{-- ============ Hero ============ --}}
<section class="mx-auto grid max-w-6xl items-center gap-10 px-4 pb-16 pt-12 sm:px-6 lg:grid-cols-[1.05fr_1fr] lg:pb-24 lg:pt-20">
    <div>
        <p class="mb-4 inline-block rounded-full bg-brand-soft px-3 py-1 text-sm font-semibold text-brand-dark">Analitik bisnis untuk UMKM</p>
        <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-ink sm:text-5xl">Usahamu sehat atau tidak? Lihat jawabannya dalam satu layar.</h1>
        <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">Usaha Scope mengubah catatan penjualan dan pengeluaranmu menjadi dashboard, grafik, skor kesehatan usaha, dan saran langkah berikutnya. Tanpa Excel yang rumit, tanpa istilah akuntansi yang bikin pusing.</p>
        <div class="mt-8 flex flex-wrap items-center gap-3">
            @auth
                <a class="btn px-6 py-3 text-base" href="{{ route('dashboard') }}">Buka dashboard</a>
            @else
                <a class="btn px-6 py-3 text-base" href="{{ route('register') }}">Daftar gratis</a>
                <a class="btn-line px-6 py-3 text-base" href="#cara-kerja">Lihat cara kerjanya</a>
            @endauth
        </div>
        <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
            <li class="flex items-center gap-2"><span class="text-brand" aria-hidden="true">✓</span> Berbahasa Indonesia, format Rupiah</li>
            <li class="flex items-center gap-2"><span class="text-brand" aria-hidden="true">✓</span> Nyaman dibuka dari HP</li>
            <li class="flex items-center gap-2"><span class="text-brand" aria-hidden="true">✓</span> Input sederhana</li>
        </ul>
    </div>

    {{-- Contoh tampilan dashboard (statis, bukan data nyata) --}}
    <div class="relative" aria-hidden="true">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-300/40 sm:p-5">
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm font-bold text-ink">Warung Bu Sari</p>
                <p class="rounded bg-slate-100 px-2 py-0.5 text-xs text-slate-600">30 hari terakhir</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-[auto_1fr]">
                <div class="flex items-center gap-4">
                    <div class="relative h-24 w-24 shrink-0">
                        <svg viewBox="0 0 140 140" class="h-24 w-24 -rotate-90">
                            <circle cx="70" cy="70" r="54" fill="none" stroke="#E2E8F0" stroke-width="14"/>
                            <circle cx="70" cy="70" r="54" fill="none" stroke="#D98E04" stroke-width="14" stroke-linecap="round" stroke-dasharray="339.3" stroke-dashoffset="95"/>
                        </svg>
                        <div class="absolute inset-0 grid place-content-center text-center"><span class="text-2xl font-extrabold leading-none text-ink">72</span></div>
                    </div>
                    <div class="sm:hidden"><p class="text-xs text-slate-500">Kesehatan usaha</p><p class="font-bold text-ink">Cukup</p></div>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><p class="text-xs text-slate-500">Omzet</p><p class="font-bold text-ink">Rp 9.420.000</p><p class="text-xs font-medium text-emerald-700">▲ 8% naik</p></div>
                    <div><p class="text-xs text-slate-500">Laba bersih</p><p class="font-bold text-ink">Rp 1.380.000</p><p class="text-xs font-medium text-emerald-700">▲ 12% naik</p></div>
                </div>
            </div>
            <div class="mt-5 flex h-28 items-end gap-1.5 border-b border-slate-200">
                @foreach ([35, 42, 38, 50, 46, 58, 52, 63, 60, 70, 66, 78] as $h)
                    <div class="flex-1 rounded-t bg-brand/80" style="height: {{ $h }}%"></div>
                @endforeach
            </div>
            <p class="mt-2 text-xs text-slate-500">Tren omzet 12 minggu</p>
            <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3">
                <p class="text-xs font-semibold text-amber-900">Saran untukmu · prioritas sedang</p>
                <p class="mt-0.5 text-sm text-amber-950">Belum ada anggaran pemasaran. Sisihkan 3–5% omzet untuk konten dan iklan kecil.</p>
            </div>
        </div>
        <p class="mt-3 text-center text-xs text-slate-400">Contoh tampilan. Angka di atas hanya ilustrasi.</p>
    </div>
</section>

{{-- ============ Masalah ============ --}}
<section class="border-y border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
        <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight text-ink">Ramai pembeli, tapi tidak tahu untung berapa?</h2>
        <p class="mt-3 max-w-2xl text-slate-600">Ini keluhan yang paling sering dialami pemilik usaha kecil. Usaha Scope dibuat untuk menjawabnya.</p>
        <div class="mt-10 grid gap-8 md:grid-cols-3">
            <div class="border-l-4 border-brand pl-5">
                <p class="font-bold text-ink">“Uangnya habis ke mana?”</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Omzet terlihat besar, tapi saldo selalu tipis. Tanpa rincian biaya, sulit menemukan kebocorannya.</p>
            </div>
            <div class="border-l-4 border-brand pl-5">
                <p class="font-bold text-ink">“Catatannya tercecer.”</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Sebagian di buku, sebagian di nota, sebagian di chat. Mau melihat tren sebulan terakhir jadi pekerjaan tersendiri.</p>
            </div>
            <div class="border-l-4 border-brand pl-5">
                <p class="font-bold text-ink">“Harus mulai benahi dari mana?”</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Banyak yang terasa perlu diperbaiki sekaligus. Yang kamu butuhkan adalah urutan prioritas, bukan daftar panjang.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ Fitur ============ --}}
<section id="fitur" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-20 sm:px-6">
    <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight text-ink">Empat hal yang kamu dapatkan</h2>
    <div class="mt-10 grid gap-5 md:grid-cols-2">
        <article class="panel">
            <p class="text-sm font-bold text-brand">1 · Dashboard perkembangan usaha</p>
            <h3 class="mt-1 text-xl font-bold text-ink">Kondisi usaha, sekali lihat</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">Omzet, total biaya, laba bersih, dan jumlah transaksi langsung dibandingkan dengan periode sebelumnya, jadi kamu tahu naik atau turun. Pilih periode 7 hari, 30 hari, 90 hari, bulan ini, atau rentang tanggal sendiri.</p>
        </article>
        <article class="panel">
            <p class="text-sm font-bold text-brand">2 · Grafik performa bisnis</p>
            <h3 class="mt-1 text-xl font-bold text-ink">Pola yang tidak terlihat di buku catatan</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">Tren omzet dan laba, ke mana uang keluar, produk terlaris, perbandingan bulan ini dengan bulan lalu, serta daftar produk dengan margin paling tipis.</p>
        </article>
        <article class="panel">
            <p class="text-sm font-bold text-brand">3 · Evaluasi kesehatan usaha</p>
            <h3 class="mt-1 text-xl font-bold text-ink">Skor 0–100, plus kuesioner organisasi</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">Skor dihitung dari lima sisi keuangan usahamu. Lalu ada kuesioner kesehatan organisasi (6 faktor, 24 pernyataan) dan checklist kesiapan usaha seperti legalitas dan pencatatan.</p>
        </article>
        <article class="panel">
            <p class="text-sm font-bold text-brand">4 · Rekomendasi pengembangan</p>
            <h3 class="mt-1 text-xl font-bold text-ink">Saran konkret, bukan teori</h3>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">Setiap saran menjelaskan kenapa muncul dan apa yang bisa dilakukan, lengkap dengan tingkat prioritas. Tandai sebagai sedang dikerjakan, selesai, atau diabaikan.</p>
        </article>
    </div>
</section>

{{-- ============ Cara kerja ============ --}}
<section id="cara-kerja" class="scroll-mt-20 border-y border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
        <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight text-ink">Mulai dalam tiga langkah</h2>
        <ol class="mt-10 grid gap-8 md:grid-cols-3">
            <li>
                <span class="grid h-10 w-10 place-content-center rounded-full bg-ink text-lg font-bold text-white">1</span>
                <h3 class="mt-4 text-lg font-bold text-ink">Daftar dan ceritakan usahamu</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Isi nama dan jenis usaha. Jenis usaha dipakai untuk menentukan target margin yang wajar di bidangmu.</p>
            </li>
            <li>
                <span class="grid h-10 w-10 place-content-center rounded-full bg-ink text-lg font-bold text-white">2</span>
                <h3 class="mt-4 text-lg font-bold text-ink">Catat penjualan dan pengeluaran</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Masukkan produk dan modalnya satu kali. Setelah itu mencatat penjualan tinggal pilih produk dan isi jumlahnya.</p>
            </li>
            <li>
                <span class="grid h-10 w-10 place-content-center rounded-full bg-ink text-lg font-bold text-white">3</span>
                <h3 class="mt-4 text-lg font-bold text-ink">Baca hasilnya, lalu kerjakan sarannya</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">Dashboard, skor, dan rekomendasi terbentuk otomatis dari datamu. Pilih satu saran prioritas tinggi dan mulai dari situ.</p>
            </li>
        </ol>
    </div>
</section>

{{-- ============ Skor kesehatan ============ --}}
<section id="skor" class="scroll-mt-20 bg-ink text-slate-200">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Skor kesehatan usaha, dihitung dari apa?</h2>
            <p class="mt-4 leading-relaxed text-slate-300">Skor memakai data 30 hari terakhir dan membandingkannya dengan 30 hari sebelumnya. Hasilnya dikelompokkan jadi tiga status.</p>
            <ul class="mt-6 space-y-2 text-sm">
                <li class="flex items-center gap-3"><span class="rounded bg-emerald-600 px-2 py-0.5 text-xs font-bold text-white">75–100</span> Sehat</li>
                <li class="flex items-center gap-3"><span class="rounded bg-amber-500 px-2 py-0.5 text-xs font-bold text-ink">50–74</span> Cukup</li>
                <li class="flex items-center gap-3"><span class="rounded bg-red-600 px-2 py-0.5 text-xs font-bold text-white">0–49</span> Perlu perhatian</li>
            </ul>
            <div class="mt-8 rounded-lg border border-white/15 bg-white/5 p-5">
                <p class="font-bold text-white">Ada kuesioner kesehatan organisasi</p>
                <p class="mt-2 text-sm leading-relaxed text-slate-300">24 pernyataan skala 1–5 di enam faktor: sumber daya, kepemimpinan, lingkungan kerja, nilai organisasi, stabilitas, dan kinerja. Hasilnya diprediksi otomatis menjadi status dari Sangat sehat sampai Kurang sehat. Ditambah checklist Ya/Belum soal NIB, NPWP, dan pencatatan. Keduanya ikut memengaruhi skor akhir dan memunculkan saran yang relevan.</p>
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 text-slate-800" aria-label="Rincian bobot skor">
            <p class="font-bold text-ink">Bobot tiap bagian</p>
            @php
                $dim = [['Profitabilitas', 30, 'Seberapa besar laba dibanding omzet'], ['Arus kas', 25, 'Uang masuk dibanding total biaya'], ['Pertumbuhan', 20, 'Omzet naik atau turun'], ['Efisiensi biaya', 15, 'Porsi biaya terhadap omzet'], ['Pelanggan dan pasar', 10, 'Jumlah transaksi naik atau turun']];
            @endphp
            <div class="mt-4 space-y-4">
                @foreach ($dim as [$nama, $bobot, $ket])
                    <div>
                        <div class="flex items-baseline justify-between text-sm"><span class="font-medium text-ink">{{ $nama }}</span><span class="font-semibold tabular-nums">{{ $bobot }}%</span></div>
                        <div class="mt-1 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-brand" style="width: {{ $bobot * 3 }}%"></div></div>
                        <p class="mt-1 text-xs text-slate-500">{{ $ket }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-500">Jika kuesioner organisasi diisi, skor akhir = 85% skor keuangan + 15% skor organisasi.</p>
        </div>
    </div>
</section>

{{-- ============ Cocok untuk ============ --}}
<section class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
    <h2 class="max-w-2xl text-3xl font-extrabold tracking-tight text-ink">Cocok untuk usaha seperti apa?</h2>
    <p class="mt-3 max-w-2xl text-slate-600">Target margin dan batas biaya disesuaikan dengan jenis usahamu, jadi penilaiannya tidak disamaratakan.</p>
    <div class="mt-8 flex flex-wrap gap-3">
        @foreach (config('umkm.jenis_usaha') as $j)
            <span class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700">{{ $j['label'] }}</span>
        @endforeach
    </div>
</section>

{{-- ============ Keamanan ============ --}}
<section class="border-y border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-16 sm:px-6 md:grid-cols-3">
        <div class="md:col-span-1">
            <h2 class="text-2xl font-extrabold tracking-tight text-ink">Data usahamu, hanya untukmu</h2>
        </div>
        <ul class="space-y-3 text-sm leading-relaxed text-slate-600 md:col-span-2">
            <li><strong class="text-ink">Terpisah per akun.</strong> Data penjualan dan keuanganmu hanya bisa dibuka lewat akunmu sendiri.</li>
            <li><strong class="text-ink">Kata sandi tidak disimpan apa adanya.</strong> Sandi diubah menjadi kode acak satu arah sebelum disimpan.</li>
            <li><strong class="text-ink">Perlindungan dasar.</strong> Ada pembatasan percobaan masuk dan perlindungan terhadap pemalsuan permintaan (CSRF).</li>
        </ul>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section id="tanya" class="mx-auto max-w-3xl scroll-mt-20 px-4 py-20 sm:px-6">
    <h2 class="text-3xl font-extrabold tracking-tight text-ink">Pertanyaan yang sering muncul</h2>
    @php
        $faq = [
            ['Apakah saya harus paham akuntansi?', 'Tidak perlu. Kamu cukup mencatat berapa yang terjual dan berapa yang dikeluarkan. Laba, margin, dan skor dihitung otomatis.'],
            ['Apa itu HPP?', 'HPP adalah modal bahan atau barang untuk satu item yang kamu jual. Contoh: segelas es teh dijual Rp5.000 dan modalnya Rp1.500, maka HPP-nya Rp1.500. Dari sini margin produk bisa dihitung.'],
            ['Apakah harus mencatat setiap hari?', 'Makin rutin makin akurat. Aplikasi menampilkan angka kelengkapan data supaya kamu tahu seberapa bisa dipercaya skornya.'],
            ['Skor kesehatan dihitung dari periode berapa?', '30 hari terakhir, dibandingkan dengan 30 hari sebelumnya. Skor tersimpan tiap hari sehingga perkembangannya bisa dilihat.'],
            ['Kuesioner organisasi itu untuk apa?', 'Untuk menilai sisi non-keuangan: sumber daya, kepemimpinan, lingkungan kerja, nilai organisasi, stabilitas, dan kinerja (24 pernyataan, skala 1–5). Ada juga checklist Ya/Belum soal legalitas dan pencatatan. Bisa diisi ulang kapan saja untuk melihat perkembangan.'],
            ['Bisa dipakai dari HP?', 'Bisa. Tampilannya menyesuaikan layar HP, jadi kamu bisa mencatat penjualan langsung dari toko.'],
        ];
    @endphp
    <div class="mt-8 divide-y divide-slate-200 border-y border-slate-200">
        @foreach ($faq as [$q, $a])
            <details class="group py-4">
                <summary class="flex cursor-pointer items-center justify-between gap-4 font-semibold text-ink">
                    {{ $q }}
                    <span class="text-xl leading-none text-brand transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</section>

{{-- ============ CTA akhir ============ --}}
<section class="px-4 pb-20 sm:px-6">
    <div class="mx-auto max-w-6xl rounded-2xl bg-brand px-6 py-14 text-center sm:px-12">
        <h2 class="text-3xl font-extrabold tracking-tight text-white">Mulai pahami usahamu hari ini</h2>
        <p class="mx-auto mt-3 max-w-xl text-brand-soft">Catat penjualan pertamamu, dan dashboard langsung terisi.</p>
        <div class="mt-8">
            @auth
                <a class="inline-flex rounded-md bg-white px-6 py-3 text-base font-bold text-brand-dark hover:bg-brand-soft" href="{{ route('dashboard') }}">Buka dashboard</a>
            @else
                <a class="inline-flex rounded-md bg-white px-6 py-3 text-base font-bold text-brand-dark hover:bg-brand-soft" href="{{ route('register') }}">Daftar gratis</a>
            @endauth
        </div>
    </div>
</section>
</main>

<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-6 text-sm text-slate-500 sm:px-6">
        <p class="font-bold text-ink">Usaha Scope</p>
        <p>© {{ date('Y') }} Usaha Scope. Analitik bisnis untuk UMKM Indonesia.</p>
    </div>
</footer>
@endsection
