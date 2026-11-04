@extends('layouts.base')

@section('body')
<div class="grid min-h-screen place-items-center px-4 py-10">
    <div class="w-full max-w-md">
        <p class="mb-6 text-center text-2xl font-extrabold tracking-tight text-ink">Usaha Scope</p>
        <div class="panel p-6 sm:p-8">
            @if (session('ok'))
                <div role="status" class="mb-4 rounded-md bg-brand-soft px-4 py-3 text-sm text-brand-dark">{{ session('ok') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@endsection
