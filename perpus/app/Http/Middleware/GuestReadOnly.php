<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GuestReadOnly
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

        // If user is guest, only allow GET requests (read-only)
        if (auth()->user()->username === 'guest') {
            // Allow GET requests (view/list)
            if ($request->isMethod('get')) {
                return $next($request);
            }
            
            // Block POST, PUT, DELETE requests
            return redirect('/pinjam')->with('error', 'Guest hanya dapat melihat daftar peminjaman. Tambah, edit, dan hapus peminjaman hanya dapat dilakukan oleh admin.');
        }

        // Admin can do anything
        return $next($request);
    }
}
