<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Pastikan pengguna sudah melengkapi profil usaha sebelum membuka fitur utama. */
class EnsureBusiness
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->business) {
            return redirect()->route('usaha.create');
        }

        return $next($request);
    }
}
