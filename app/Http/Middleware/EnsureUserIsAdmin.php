<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Halaman admin (CRUD landing page) cuma boleh diakses akun dengan role 'admin'.
     * Akun guru yang coba akses lewat URL langsung akan ditolak (403).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'admin') {
            abort(403, 'Halaman ini khusus untuk admin.');
        }

        return $next($request);
    }
}
