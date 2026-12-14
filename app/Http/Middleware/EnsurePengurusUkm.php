<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePengurusUkm
{
    public function handle(Request $request, Closure $next): Response
    {
        $mahasiswa = Auth::user()?->mahasiswa;

        if (! $mahasiswa || ! $mahasiswa->isPengurus()) {
            return redirect()->route('mahasiswa.dashboard')
                ->with('error', 'Fitur ini khusus mahasiswa dengan jabatan struktural Pengurus UKM.');
        }

        return $next($request);
    }
}
