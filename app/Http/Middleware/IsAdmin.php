<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login DAN role-nya 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Lanjut ke route yang dituju
        }

        // Jika bukan admin, tampilkan error 403 (Forbidden)
        abort(403, 'Unauthorized. Admin only.');
    }
}