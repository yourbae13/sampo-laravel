<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pengguna wajib melengkapi profil sebelum melakukan pemesanan tiket.
 * Setelah profil disimpan, pengguna dikembalikan ke halaman yang tadi dituju.
 */
class ProfilLengkap
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('web');

        if ($user && !$user->profilLengkap()) {
            if ($request->isMethod('GET')) {
                session()->put('url.intended', $request->fullUrl());
            }

            return redirect()->route('pengguna.profil')
                ->with('warning', 'Lengkapi profil kamu terlebih dahulu sebelum memesan tiket.');
        }

        return $next($request);
    }
}
