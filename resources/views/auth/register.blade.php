@extends('layouts.guest')
@section('title', 'Daftar · Usaha Scope')

@section('content')
<h1 class="text-xl font-bold text-ink">Buat akun</h1>
<p class="mt-1 text-sm text-slate-500">Butuh 1 menit. Setelah itu kamu bisa mulai mencatat penjualan.</p>

<form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
    @csrf
    <div>
        <label class="lbl" for="name">Nama kamu</label>
        <input class="inp" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="email">Email</label>
        <input class="inp" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="password">Kata sandi</label>
        <div class="relative">
            <input class="inp pr-12" id="password" name="password" type="password" required autocomplete="new-password">
            <button class="absolute inset-y-0 right-0 px-3 text-brand-dark hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg class="h-5 w-5" data-password-icon="show" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg class="hidden h-5 w-5" data-password-icon="hide" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a13 13 0 0 1-3 3.8M6.6 6.6C3.9 8.4 2 12 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4.1-.8"/>
                </svg>
            </button>
        </div>
        <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter, berisi huruf dan angka.</p>
        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="password_confirmation">Ulangi kata sandi</label>
        <div class="relative">
            <input class="inp pr-12" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            <button class="absolute inset-y-0 right-0 px-3 text-brand-dark hover:text-brand focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand" type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg class="h-5 w-5" data-password-icon="show" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg class="hidden h-5 w-5" data-password-icon="hide" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a13 13 0 0 1-3 3.8M6.6 6.6C3.9 8.4 2 12 2 12s3.6 7 10 7a10.8 10.8 0 0 0 4.1-.8"/>
                </svg>
            </button>
        </div>
    </div>
    <button class="btn w-full">Daftar</button>
</form>
<p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a class="font-semibold text-brand underline" href="{{ route('login') }}">Masuk</a></p>
@endsection
