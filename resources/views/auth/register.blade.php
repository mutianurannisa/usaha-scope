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
        <input class="inp" id="password" name="password" type="password" required autocomplete="new-password">
        <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter, berisi huruf dan angka.</p>
        @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="password_confirmation">Ulangi kata sandi</label>
        <input class="inp" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
    </div>
    <button class="btn w-full">Daftar</button>
</form>
<p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a class="font-semibold text-brand underline" href="{{ route('login') }}">Masuk</a></p>
@endsection
