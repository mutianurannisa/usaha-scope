@extends('layouts.guest')
@section('title', 'Masuk · Usaha Scope')

@section('content')
<h1 class="text-xl font-bold text-ink">Masuk ke akunmu</h1>
<p class="mt-1 text-sm text-slate-500">Lihat perkembangan usahamu hari ini.</p>

<form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
    @csrf
    <div>
        <label class="lbl" for="email">Email</label>
        <input class="inp" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="password">Kata sandi</label>
        <input class="inp" id="password" name="password" type="password" required autocomplete="current-password">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="ingat" value="1" class="rounded border-slate-300"> Ingat saya di perangkat ini
    </label>
    <button class="btn w-full">Masuk</button>
</form>
<p class="mt-6 text-center text-sm text-slate-600">Belum punya akun? <a class="font-semibold text-brand underline" href="{{ route('register') }}">Daftar gratis</a></p>
@endsection
