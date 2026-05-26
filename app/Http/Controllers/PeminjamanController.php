<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // ==========================================
    // SIDE USER: AJUKAN PINJAM BUKU
    // ==========================================
    public function store($id)
    {
        // 1. Pastikan user sudah login bray
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Lu harus login terlebih dahulu untuk meminjam buku!');
        }

        $buku = Buku::findOrFail($id);
        $userId = Auth::id();

        // 2. Cek apakah user sudah mengajukan buku ini sebelumnya dan masih pending/dipinjam
        $cekPeminjaman = Peminjaman::where('user_id', $userId)
                                    ->where('buku_id', $id)
                                    ->whereIn('status', ['pending', 'dipinjam'])
                                    ->first();

        if ($cekPeminjaman) {
            return redirect()->back()->with('error', 'Lu sudah mengajukan atau sedang meminjam buku ini bray!');
        }

        // 3. Simpan data pengajuan ke database dengan status 'pending'
        Peminjaman::create([
            'user_id'              => $userId,
            'buku_id'              => $buku->id,
            'tanggal_peminjaman'   => Carbon::now()->toDateString(),
            // Set batas pengembalian otomatis default 7 hari kedepan
            'tanggal_pengembalian' => Carbon::now()->addDays(7)->toDateString(), 
            'status'               => 'pending', // Supaya masuk ke list "Pending" di halaman admin lu bray
        ]);

        return redirect()->back()->with('success', 'Pengajuan pinjam buku berhasil! Menunggu persetujuan admin.');
    }

    // ==========================================
    // SIDE ADMIN/PETUGAS: SETUJUI PEMINJAMAN
    // ==========================================
    public function setujui($id)
    {
        // 1. Cari data di database berdasarkan ID yang diklik
        $peminjaman = Peminjaman::findOrFail($id);

        // 2. Update status dari pending menjadi dipinjam, dan set tanggal pinjam hari ini nyata
        $peminjaman->update([
            'status'             => 'dipinjam',
            'tanggal_peminjaman' => Carbon::now()->toDateString(),
        ]);

        // 3. Balikin ke halaman kelola peminjaman dengan alert sukses
        return redirect()->back()->with('success', 'Peminjaman buku berhasil disetujui! Status masuk database.');
    }

    // ==========================================
    // SIDE ADMIN/PETUGAS: KEMBALIKAN BUKU
    // ==========================================
    public function kembali($id)
    {
        // 1. Cari data di database berdasarkan ID yang diklik
        $peminjaman = Peminjaman::findOrFail($id);

        // 2. Update status menjadi kembali/selesai, dan kunci tanggal pengembaliannya hari ini
        $peminjaman->update([
            'status'               => 'kembali', // atau 'selesai' sesuai standar nama status di db lu
            'tanggal_pengembalian' => Carbon::now()->toDateString(),
        ]);

        return redirect()->back()->with('success', 'Buku telah berhasil dikembalikan ke perpustakaan!');
    }
}