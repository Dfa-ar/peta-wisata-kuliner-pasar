<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika tidak login ATAU emailnya bukan admin
        if (!Auth::check() || Auth::user()->email !== 'admin@gmail.com') {
            abort(403, 'AKSES DITOLAK: Anda bukan Admin.');
        }

        return $next($request);
    }
}