<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsUser
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login DAN role-nya 'user'
        if (Auth::check() && Auth::user()->role === 'user') {
            return $next($request); // Lanjut ke route yang dituju
        }

        // Jika bukan user, tampilkan error 403 (Forbidden)
        abort(403, 'Unauthorized. User only.');
    }
}