<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori; 
use App\Models\Bookmark; // 🟩 Tetap dipertahankan untuk kebutuhan profile
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    // ==========================================
    // 1. HALAMAN UTAMA / DASHBOARD USER (Pembaca)
    // ==========================================
    public function index(Request $request)
    {
        // Halaman depan murni mengambil data kategori untuk dipajang sebagai menu folder
        $kategori = Kategori::all(); 

        // Tidak perlu memanggil query Buku di sini agar performa pemuatan awal tetap ringan
        return view('user.homeuser', compact('kategori'));
    }

    // ==========================================
    // 2. HALAMAN SEMUA KOLEKSI BUKU (DENGAN FILTER KATEGORI & SISTEM PENCARIAN)
    // ==========================================
    public function koleksi(Request $request) 
    {
        // 1. Ambil semua data kategori untuk kebutuhan nama header atau komponen navigasi
        $kategori = Kategori::all();

        // 2. Siapkan query builder dasar dari model Buku
        $query = Buku::query();

        // 3. KUNCI FILTER: Saring buku secara ketat berdasarkan ID kategori dari URL (?kategori=ID)
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_id', $request->kategori);
        }

        // 4. KUNCI SEARCH: Jika user mengetik sesuatu di kolom pencarian (?search=kata_kunci)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            // Menggunakan nested where (grup closure) agar filter pencarian mengisolasi teks 
            // tanpa merusak batasan foreign key kategori yang sudah ditentukan di atas
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('penulis', 'like', '%' . $search . '%');
            });
        } else {
            // Jika tidak ada kata kunci pencarian, urutkan data buku terbaru
            $query->latest();
        }

        // 5. Eksekusi query final yang telah dikunci parameternya
        $buku = $query->get();

        return view('user.koleksi', compact('buku', 'kategori'));
    }

    // ==========================================
    // 3. HALAMAN DETAIL BUKU
    // ==========================================
    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        
        $ulasanRaw = DB::table('ulasan')
            ->join('users', 'ulasan.user_id', '=', 'users.id')
            ->where('ulasan.buku_id', $id)
            ->select('ulasan.*', 'users.name as nama_user')
            ->orderBy('ulasan.created_at', 'desc')
            ->get();

        // 🟩 OPTIMASI: Dibungkus ke collect() supaya method ->count() dan ->isEmpty() di file Blade tidak error bray
        $ulasan = collect($ulasanRaw);

        $rataRataRating = DB::table('ulasan')->where('buku_id', $id)->avg('rating') ?? 0;

        // 🟩 HITUNG KUOTA: Total pinjaman aktif untuk proteksi visual tombol di komponen Blade
        $jumlahPinjamanAktif = 0;
        if (Auth::check()) {
            $jumlahPinjamanAktif = DB::table('peminjaman')
                ->where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'dipinjam'])
                ->count();
        }
        
        return view('user.detailbuku', compact('buku', 'ulasan', 'rataRataRating', 'jumlahPinjamanAktif'));
    }

    // ==========================================
    // 4. PROSES PINJAM BUKU (Aksi POST ke Database)
    // ==========================================
    public function pinjamBuku(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Lu harus login terlebih dahulu untuk meminjam buku!');
        }

        $user = Auth::user();

        // 🟩 VALIDASI KEDUA (BACKEND): Cek batasan kuota maksimal 2 peminjaman aktif agar tidak bisa ditembus lewat inspect element
        $jumlahPinjamanAktif = DB::table('peminjaman')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'dipinjam'])
            ->count();

        if ($jumlahPinjamanAktif >= 2) {
            return redirect()->back()->with('error', 'Gagal meminjam! Batas maksimal peminjaman aktif adalah 2 buku bray. Silakan kembalikan buku yang sedang kamu pinjam terlebih dahulu.');
        }

        $request->validate([
            'tanggal_peminjaman'   => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_peminjaman',
        ]);

        $buku = Buku::findOrFail($id);

        try {
            DB::beginTransaction();

            $cekPeminjaman = DB::table('peminjaman')
                ->where('user_id', $user->id)
                ->where('buku_id', $buku->id)
                ->whereIn('status', ['pending', 'dipinjam'])
                ->first();

            if ($cekPeminjaman) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Lu sudah mengajukan atau sedang meminjam buku ini bray, tunggu proses sebelumnya selesai!');
            }

            $peminjamanId = DB::table('peminjaman')->insertGetId([
                'user_id'              => $user->id,
                'buku_id'              => $buku->id,
                'tanggal_peminjaman'   => $request->tanggal_peminjaman,   
                'tanggal_pengembalian' => $request->tanggal_pengembalian, 
                'status'               => 'pending', 
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            DB::commit();

            return redirect()->route('user.buku.cetak', $peminjamanId)
                             ->with('success', 'Permintaan peminjaman berhasil dikirim! Silakan cetak atau simpan struk bukti ini.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Pinjam Buku Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pengajuan peminjaman: ' . $e->getMessage());
        }
    }

    // ==========================================
    // 5. HALAMAN TAMPILAN BUKTI / STRUK PEMINJAMAN
    // ==========================================
    public function cetakBukti($id)
    {
        $peminjaman = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->where('peminjaman.id', $id)
            ->select('peminjaman.*', 'buku.judul', 'users.name as nama_user')
            ->first();

        if (!$peminjaman) {
            return redirect()->route('user.profile')->with('error', 'Data bukti peminjaman tidak ditemukan bray!');
        }

        return view('user.cetak_bukti', compact('peminjaman'));
    }

    // ==========================================
    // 6. HALAMAN PROFIL & HISTORI PEMINJAMAN (DASHBOARD USER)
    // ==========================================
    public function profile()
    {
        $user = Auth::user();
        
        $histori = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->where('peminjaman.user_id', $user->id)
            ->select('peminjaman.*', 'buku.judul', 'buku.cover') 
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        $bookmarks = Bookmark::with('buku')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.profile', compact('user', 'histori', 'bookmarks'));
    }

    // ==========================================
    // 7. SIMPAN ULASAN BUKU
    // ==========================================
    public function ulasanStore(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'ulasan'  => 'required|string|min:5',
            'rating'  => 'required|integer|min:1|max:5',
        ]);

        try {
            DB::table('ulasan')->insert([
                'user_id'    => Auth::id(),
                'buku_id'    => $request->buku_id,
                'ulasan'     => $request->ulasan,
                'rating'     => $request->rating,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->back()->with('success', 'Ulasan berhasil disimpan, terima kasih!');
        } catch (\Exception $e) {
            Log::error('Ulasan Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyimpan ulasan.');
        }
    }

    // ==========================================
    // 8. PROSES PENGEMBALIAN BUKU MANDIRI OLEH USER
    // ==========================================
    public function kembalikanBukuUser($id)
    {
        try {
            DB::beginTransaction();

            $peminjaman = DB::table('peminjaman')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->where('status', 'dipinjam')
                ->first();

            if (!$peminjaman) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan atau statusnya sudah berubah bray!');
            }

            DB::table('peminjaman')
                ->where('id', $id)
                ->where('user_id', Auth::id())
                ->update([
                    'status'     => 'dikembalikan',
                    'updated_at' => now()
                ]);

            DB::commit();
            return redirect()->back()->with('success', 'Buku berhasil dikembalikan! Makasih banyak bray.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('User Return Book Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses pengembalian buku bray: ' . $e->getMessage());
        }
    }

    // ==========================================
    // 9. PROSES TOGGLE BOOKMARK / SIMPAN BUKU
    // ==========================================
    public function toggleBookmark($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Lu harus login terlebih dahulu untuk menyimpan buku!');
        }

        $userId = Auth::id();

        try {
            $cekBookmark = DB::table('bookmarks')
                ->where('user_id', $userId)
                ->where('buku_id', $id)
                ->first();

            if ($cekBookmark) {
                DB::table('bookmarks')
                    ->where('user_id', $userId)
                    ->where('buku_id', $id)
                    ->delete();

                return redirect()->back()->with('success', 'Buku berhasil dihapus dari daftar simpanan bray.');
            } else {
                DB::table('bookmarks')->insert([
                    'user_id'    => $userId,
                    'buku_id'    => $id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->back()->with('success', 'Buku berhasil disimpan ke daftar histori membaca kamu!');
            }
        } catch (\Exception $e) {
            Log::error('Bookmark Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memproses penyimpanan buku.');
        }
    }
}