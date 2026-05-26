<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // 🟩 Import class Auth agar VS Code tidak eror/kuning

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek: Jika pengguna BELUM login sama sekali
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // 2. Cek: Apakah role pengguna ada di dalam daftar role yang diizinkan?
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Jika SUDAH login tapi role TIDAK cocok:
        // Kembalikan ke dashboard/home masing-masing role secara aman (ANTI LOOP!)
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }

        // Jika role 'user' (member/siswa) nyasar ke halaman admin/petugas,
        // Alihkan dia ke rute beranda user, JANGAN ke /homelogin!
        if ($user->role === 'user') {
            return redirect()->route('user.home')->with('error', 'Waduh! Kamu tidak punya akses ke halaman admin/petugas.');
        }

        // Antisipasi terakhir jika ada role aneh/tidak terdaftar di luar 3 role di atas
        // 🟩 FIX: Menggunakan guard('web') agar VS Code mendeteksi method dengan sempurna dan garis kuning hilang bray!
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('error', 'Akses ditolak. Role tidak dikenali.');
    }
}