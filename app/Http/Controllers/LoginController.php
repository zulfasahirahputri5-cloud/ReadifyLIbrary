<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // 🟩 PENTING: Untuk nyari data user saat switch role

class LoginController extends Controller
{
    // ==========================================
    // 1. Menampilkan Halaman Login Satu Pintu
    // ==========================================
    public function showLoginForm()
    {
        return view('user/loginuser');
    }

    // ==========================================
    // 2. Memproses Aksi Login (Multi-Role)
    // ==========================================
    public function login(Request $request)
    {
        // Validasi input form
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Proses autentikasi akun ke database
        if (Auth::attempt($credentials)) {
            // Jika login berhasil, buat ulang session untuk keamanan
            $request->session()->regenerate();

            // 🟩 FIX: Kita langsung panggil method redirect internal di sini agar flash message ->with() bekerja 100%
            return $this->redirectUserByRole()->with('success', 'Selamat datang kembali!');
        }

        // Jika email atau password salah, balikin ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // ==========================================
    // 3. Polisi Lalu Lintas Pembagi Halaman
    // ==========================================
    public function redirectUserByRole()
    {
        $user = Auth::user();

        // Jika user belum login tapi nyasar, lempar ke login
        if (!$user) {
            return redirect()->route('login');
        }

        // ── PENGALIHAN RUTE BERDASARKAN ROLE USER ──
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } 
        
        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        if ($user->role === 'user') {
            return redirect()->route('user.home');
        }

        // Jika ada role aneh yang tidak terdaftar, paksa logout
        Auth::logout();
        return redirect()->route('login')->with('error', 'Role akun Anda tidak valid.');
    }

    // ==========================================
    // 4. Fitur Sakti Switch Role (Bypass Login untuk Testing)
    // ==========================================
    public function switchRole($target_role)
    {
        // 1. Batasi daftar role yang valid untuk keamanan
        $allowed_roles = ['admin', 'petugas', 'user'];
        if (!in_array($target_role, $allowed_roles)) {
            return back()->with('error', 'Role target tidak dikenali!');
        }

        // 2. Cari baris data pertama di tabel users yang memiliki role tersebut
        $userToSwitch = User::where('role', $target_role)->first();

        // 3. Validasi jika data user dengan role tersebut belum dibuat di database
        if (!$userToSwitch) {
            return back()->with('error', "Gagal pindah! Akun dengan role '{$target_role}' tidak ditemukan di database.");
        }

        // 4. Eksekusi login paksa menggunakan instance user yang ditemukan
        Auth::login($userToSwitch);
        
        // 5. Segarkan session ID agar data hak akses lama terhapus total
        request()->session()->regenerate();

        // 6. 🟩 FIX: Panggil redirectUserByRole() dan sambungkan flash message dengan benar
        return $this->redirectUserByRole()->with('success', "Berhasil pindah identitas ke mode: {$target_role}");
    }
}