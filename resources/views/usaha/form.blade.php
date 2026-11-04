@extends($biz ? 'layouts.app' : 'layouts.guest')
@section('title', ($biz ? 'Profil usaha' : 'Data usaha') . ' · Usaha Scope')

@section('content')
<h1 class="text-xl font-bold text-ink">{{ $biz ? 'Profil usaha' : 'Ceritakan usahamu' }}</h1>
<p class="mt-1 text-sm text-slate-500">Jenis usaha dipakai untuk menentukan target margin dan biaya yang wajar saat menilai kesehatan usahamu.</p>

<form method="POST" action="{{ $biz ? route('usaha.update') : route('usaha.store') }}" class="mt-6 space-y-4 {{ $biz ? 'panel max-w-xl' : '' }}">
    @csrf
    @if ($biz) @method('PUT') @endif

    <div>
        <label class="lbl" for="nama">Nama usaha</label>
        <input class="inp" id="nama" name="nama" value="{{ old('nama', $biz?->nama) }}" required>
        @error('nama')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="lbl" for="jenis_usaha">Jenis usaha</label>
        <select class="inp" id="jenis_usaha" name="jenis_usaha" required>
            @foreach (config('umkm.jenis_usaha') as $key => $j)
                <option value="{{ $key }}" @selected(old('jenis_usaha', $biz?->jenis_usaha) === $key)>{{ $j['label'] }}</option>
            @endforeach
        </select>
        @error('jenis_usaha')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="lbl" for="kota">Kota <span class="font-normal text-slate-400">(opsional)</span></label>
            <input class="inp" id="kota" name="kota" value="{{ old('kota', $biz?->kota) }}">
        </div>
        <div>
            <label class="lbl" for="tanggal_mulai">Mulai usaha <span class="font-normal text-slate-400">(opsional)</span></label>
            <input class="inp" id="tanggal_mulai" name="tanggal_mulai" type="date" max="{{ now()->toDateString() }}" value="{{ old('tanggal_mulai', $biz?->tanggal_mulai?->toDateString()) }}">
            @error('tanggal_mulai')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <button class="btn">{{ $biz ? 'Simpan perubahan' : 'Simpan dan lanjut' }}</button>
</form>
@endsection
