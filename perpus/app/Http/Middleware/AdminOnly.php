<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in
        if (!auth()->check()) {
            return redirect('/login');
        }

        // Check if user is NOT guest
        if (auth()->user()->username !== 'guest') {
            return $next($request);
        }

        // Guest user tried to access admin-only route
        return redirect('/pinjam')->with('error', 'Guest tidak memiliki akses ke halaman ini. Hanya admin yang dapat mengelola buku dan anggota.');
    }
}
