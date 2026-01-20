<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. PERBAIKAN: Pastikan pengecekan level benar-benar presisi
        // Menggunakan Auth::user()->level sesuai kolom di database
        if (Auth::user()->level !== 'admin') {
            // Jika bukan admin, arahkan ke halaman absensi dengan pesan peringatan
            // Ini lebih baik daripada 'abort(403)' agar user tidak bingung
            return redirect()->route('absensi.index')->with('error', 'Akses Ditolak! Halaman tersebut hanya untuk Administrator.');
        }

        return $next($request);
    }
}
