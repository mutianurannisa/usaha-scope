<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusinessController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'jenis_usaha' => ['required', Rule::in(array_keys(config('umkm.jenis_usaha')))],
            'kota' => ['nullable', 'string', 'max:80'],
            'tanggal_mulai' => ['nullable', 'date', 'before_or_equal:today'],
        ];
    }

    public function create(Request $request)
    {
        if ($request->user()->business) {
            return redirect()->route('dashboard');
        }

        return view('usaha.form', ['biz' => null]);
    }

    public function store(Request $request)
    {
        if ($request->user()->business) {
            return redirect()->route('dashboard');
        }

        $request->user()->business()->create($request->validate($this->rules()));

        return redirect()->route('dashboard')->with('ok', 'Profil usaha tersimpan. Mulai catat penjualan pertamamu.');
    }

    public function edit(Request $request)
    {
        return view('usaha.form', ['biz' => $request->user()->business]);
    }

    public function update(Request $request)
    {
        $request->user()->business->update($request->validate($this->rules()));

        return back()->with('ok', 'Profil usaha diperbarui.');
    }
}
