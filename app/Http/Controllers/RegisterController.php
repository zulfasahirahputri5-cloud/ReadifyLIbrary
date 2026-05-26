<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; 
use Illuminate\Http\RedirectResponse; // Ditambahkan untuk type-hinting Laravel modern

class RegisterController extends Controller
{
    /**
     * Memproses data pendaftaran akun pengguna baru.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'alamat' => 'required|string|min:5|max:500', // <-- UPDATE 1: Validasi alamat wajib diisi
            'password' => [
                'required',
                'string',
                'min:8', 
                'confirmed' 
            ],
        ], [
            'email.unique' => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'alamat.required' => 'Alamat lengkap wajib diisi.', // <-- UPDATE 2: Pesan eror khusus alamat
            'alamat.min' => 'Alamat minimal harus terdiri dari 5 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        try {
            DB::beginTransaction();
            
            // Proses pembuatan data user baru ke database
            User::create([
                'name' => strip_tags($request->name),
                'email' => strtolower(trim($request->email)),
                'alamat' => strip_tags($request->alamat), // <-- UPDATE 3: Alamat disimpan & dibersihkan dari tag HTML berbahaya
                'password' => Hash::make($request->password), 
            ]);

            DB::commit();

            // DIJAGA: Tetap mengarahkan ke halaman login tanpa otomatis login (sesuai request)
            return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun baru Anda.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Register Error: ' . $e->getMessage());

            return back()
                ->withInput($request->only('name', 'email', 'alamat')) // <-- UPDATE 4: Input alamat dipertahankan jika sistem eror
                ->withErrors(['msg' => 'Maaf, terjadi masalah teknis. Silakan coba lagi nanti.']);
        }
    }
}