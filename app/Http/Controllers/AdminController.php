<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori; 
use App\Models\Buku; 
use App\Models\User; 
use App\Notifications\BukuDisetujui; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Helper privat untuk menentukan prefix rute secara dinamis berdasarkan URL halaman saat ini.
     * Ini taktik ampuh biar tombol Tambah/Edit kembali ke halaman asalnya (admin atau petugas) bray!
     */
    private function getDynamicRoute()
    {
        return (request()->is('admin/*') || request()->is('admin')) ? 'admin' : 'petugas';
    }

    // ==========================================
    // 1. DASHBOARD AREA
    // ==========================================
    public function index()
    {
        $role = Auth::user()->role; 
        $totalBuku = Buku::count();
        $totalKategori = Kategori::count(); 
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalPeminjam = User::where('role', 'user')->count();

        $stats = [
            'total_peminjaman' => DB::table('peminjaman')->count(), 
            'pengembalian'     => DB::table('peminjaman')->whereIn('status', ['selesai', 'dikembalikan'])->count(),      
            'akun_banned'      => User::where('status', 'banned')->count(),        
            'user_aktif'       => User::where('status', 'aktif')->count()
        ];

        // 🛠️ FIX VIEW: Dipaksa menggunakan folder admin agar petugas tidak mengalami view not found bray!
        return view('admin.dashboard', compact('totalBuku', 'totalKategori', 'totalPetugas', 'totalPeminjam', 'stats', 'role'));
    }

    // ==========================================
    // 2. KELOLA KATEGORI (CRUD)
    // ==========================================
    public function kategori()
    {
        $role = Auth::user()->role;
        $kategori = Kategori::all(); 
        
        // 🛠️ FIX VIEW: Menggunakan file blade di folder admin secara bersama-sama bray!
        return view('admin.kategori', compact('kategori', 'role'));
    }

    public function kategoriCreate()
    {
        // 🛠️ FIX VIEW: Menggunakan file blade tambah di folder admin
        return view('admin.kategori_tambah');
    }

    public function kategoriStore(Request $request)
    {
        // 🛠️ UPDATE: Menjamin validasi mengunci kolom nama_kategori sesuai struktur phpMyAdmin lu
        $request->validate(['nama_kategori' => 'required|unique:kategori,nama_kategori']);
        
        // 🛠️ UPDATE: Memastikan data di-insert secara eksplisit ke kolom nama_kategori bray!
        Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]); 
        
        $routePrefix = $this->getDynamicRoute(); // 🟩 Redirect dinamis sesuai jalur masuk URL
        return redirect()->route($routePrefix . '.kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function kategoriEdit($id)
    {
        $kategori = Kategori::findOrFail($id); 
        // 🛠️ FIX VIEW: Menggunakan file blade edit di folder admin
        return view('admin.kategori_edit', compact('kategori'));
    }

    public function kategoriUpdate(Request $request, $id)
    {
        $request->validate(['nama_kategori' => 'required|unique:kategori,nama_kategori,' . $id]);
        $kategori = Kategori::findOrFail($id); 
        
        // 🛠️ UPDATE: Memastikan data update terkunci aman ke kolom nama_kategori
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);
        
        $routePrefix = $this->getDynamicRoute(); // 🟩 Redirect dinamis sesuai jalur masuk URL
        return redirect()->route($routePrefix . '.kategori')->with('success', 'Kategori diperbarui!');
    }

    public function kategoriDelete($id)
    {
        $kategori = Kategori::findOrFail($id); 
        if (Buku::where('kategori_id', $id)->exists()) {
            return redirect()->back()->with('error', 'Kategori masih digunakan oleh buku!');
        }
        $kategori->delete();
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }

    // ==========================================
    // 3. KELOLA PETUGAS (Hanya Akses Admin)
    // ==========================================
    public function petugas()
    {
        $role = Auth::user()->role;
        $petugas = User::where('role', 'petugas')->get();
        // 🟩 SATU FOLDER: Dikunci ke folder admin
        return view('admin.petugas', compact('petugas', 'role'));
    }

    public function petugasCreate()
    {
        // 🟩 SATU FOLDER: Dikunci ke folder admin
        return view('admin.petugas_tambah');
    }

    public function petugasStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'status' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
            'status' => $request->status,
        ]);

        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function petugasDelete($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.petugas')->with('success', 'Petugas dihapus!');
    }

    // ==========================================
    // 4. KELOLA USER (Hanya Akses Admin)
    // ==========================================
    public function user()
    {
        $role = Auth::user()->role;
        $users = User::where('role', 'user')->get();
        // 🟩 SATU FOLDER: Dikunci ke folder admin
        return view('admin.user', compact('users', 'role'));
    }

    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        // 🟩 SATU FOLDER: Dikunci ke folder admin
        return view('admin.user_edit', compact('user')); 
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'status']));
        return redirect()->route('admin.user')->with('success', 'User diperbarui!');
    }

    public function userDelete($id)
    {
        User::findOrFail($id)->delete(); 
        return redirect()->route('admin.user')->with('success', 'User dihapus!');
    }

    // ==========================================
    // 5. KELOLA BUKU (CRUD)
    // ==========================================
    public function buku()
    {
        $role = Auth::user()->role;
        $buku = Buku::with('kategori')->get(); 
        
        // 🛠️ FIX VIEW: Dipaksa lari ke folder admin agar tidak error saat diakses petugas
        return view('admin.buku', compact('buku', 'role'));
    }

    public function bukuCreate()
    {
        $kategori = Kategori::all(); 
        // 🛠️ FIX VIEW: Dipaksa menggunakan file form tambah milik folder admin bray
        return view('admin.buku_tambah', compact('kategori'));
    }

    public function bukuStore(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required', 
            'cover' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Buku::create($data);
        
        $routePrefix = $this->getDynamicRoute(); // 🟩 Redirect dinamis sesuai jalur masuk URL
        return redirect()->route($routePrefix . '.buku')->with('success', 'Buku disimpan!');
    }

    public function bukuEdit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all(); 
        // 🛠️ FIX VIEW: Dipaksa mengarah ke file edit milik folder admin
        return view('admin.buku_edit', compact('buku', 'kategori'));
    }

    public function bukuUpdate(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('cover')) {
            if ($buku->cover) Storage::disk('public')->delete($buku->cover);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $buku->update($data);
        
        $routePrefix = $this->getDynamicRoute(); // 🟩 Redirect dinamis sesuai jalur masuk URL
        return redirect()->route($routePrefix . '.buku')->with('success', 'Buku diupdate!');
    }

    public function bukuDelete($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->cover) Storage::disk('public')->delete($buku->cover);
        $buku->delete();
        return redirect()->back()->with('success', 'Buku dihapus!');
    }

    // ==========================================
    // 6. KELOLA PEMINJAMAN (REFACTOR LOGIC)
    // ==========================================
    public function peminjam()
    {
        $role = Auth::user()->role;

        $peminjaman = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->join('users', 'peminjaman.user_id', '=', 'users.id')
            ->select(
                'peminjaman.*',
                'users.name as user', 
                'buku.judul as buku',
                'peminjaman.tanggal_peminjaman as tgl_pinjam',   
                'peminjaman.tanggal_pengembalian as jatuh_tempo' 
            )
            ->orderBy('peminjaman.created_at', 'desc')
            ->get();

        // 🛠️ FIX VIEW: Diarahkan ke file peminjam milik folder admin secara global bray
        return view('admin.peminjam', compact('peminjaman', 'role'));
    }

    /**
     * 🟩 FIX UPDATE LOGIC: Menangani persetujuan pinjam dan pengembalian buku 
     * secara terpadu melalui kiriman parameter request status dari file Blade bray!
     */
    public function updatePeminjam(Request $request, $id)
    {
        $peminjamanRaw = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select('peminjaman.*', 'buku.judul as buku')
            ->where('peminjaman.id', $id)
            ->first();

        if (!$peminjamanRaw) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan!');
        }

        $statusBaru = $request->input('status');

        // Update status di DB secara fleksibel (bisa dipinjam atau selesai)
        DB::table('peminjaman')->where('id', $id)->update([
            'status' => $statusBaru,
            'updated_at' => now()
        ]);

        // Kirim notifikasi ke user HANYA jika statusnya disetujui (berubah jadi 'dipinjam')
        if ($statusBaru == 'dipinjam') {
            $user = User::find($peminjamanRaw->user_id);
            if ($user) {
                $user->notify(new BukuDisetujui($peminjamanRaw));
            }
            return redirect()->back()->with('success', 'Permintaan peminjaman berhasil disetujui!');
        }

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan ke rak!');
    }

    // ==========================================
    // 7. ULASAN AREA (Hanya Akses Admin)
    // ==========================================
    public function ulasan()
    {
        $role = Auth::user()->role;

        $ulasan = DB::table('ulasan')
            ->join('buku', 'ulasan.buku_id', '=', 'buku.id')
            ->join('users', 'ulasan.user_id', '=', 'users.id')
            ->select('ulasan.*', 'users.name as user', 'buku.judul as buku')
            ->orderBy('ulasan.created_at', 'desc')
            ->get();

        // 🟩 SATU FOLDER: Dikunci ke folder admin
        return view('admin.ulasan', compact('ulasan', 'role'));
    }

    public function ulasanDelete($id)
    {
        $ulasan = DB::table('ulasan')->where('id', $id)->first();
        if ($ulasan) {
            DB::table('ulasan')->where('id', $id)->delete();
            return redirect()->back()->with('success', 'Ulasan berhasil dihapus!');
        }
        return redirect()->back()->with('error', 'Ulasan tidak ditemukan.');
    }

    public function bannedUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => 'banned']);
        return redirect()->back()->with('success', 'User di-banned!');
    }

    // ==========================================
    // 8. LAPORAN AREA (NEW REFACTORING FOR HUB-CARD PRINT)
    // ==========================================
    public function laporan()
    {
        $role = Auth::user()->role; 
        
        // Mengalkulasi statistik riil untuk ditaruh di badge angka masing-masing kartu bray!
        $stats = [
            'total_buku'       => Buku::count(),
            'total_peminjaman' => DB::table('peminjaman')->whereIn('status', ['pending', 'dipinjam'])->count(), 
            'pengembalian'     => DB::table('peminjaman')->whereIn('status', ['selesai', 'dikembalikan'])->count(), 
            'total_user'       => User::where('role', 'user')->count(), 
            'total_petugas'    => User::where('role', 'petugas')->count()
        ];

        // 🛠️ FIX VIEW: Dipaksa mengarah ke file laporan di folder admin bray
        return view('admin.laporan', compact('stats', 'role')); 
    }

    public function cetakLaporan(Request $request)
    {
        $jenis = $request->query('jenis', 'buku'); // Membaca tipe laporan dari link (?jenis=xxx)
        $data = [];

        // Memilah data query database secara spesifik berdasarkan kartu laporan yang diklik bray
        if ($jenis == 'buku') {
            $data = Buku::with('kategori')->orderBy('judul', 'asc')->get();
        } 
        elseif ($jenis == 'peminjaman') {
            $data = DB::table('peminjaman')
                ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
                ->join('users', 'peminjaman.user_id', '=', 'users.id')
                ->select('peminjaman.*', 'users.name as user', 'buku.judul as buku', 'peminjaman.tanggal_peminjaman as tgl_pinjam', 'peminjaman.tanggal_pengembalian as jatuh_tempo')
                ->whereIn('peminjaman.status', ['pending', 'dipinjam'])
                ->orderBy('peminjaman.created_at', 'desc')->get();
        } 
        elseif ($jenis == 'pengembalian') {
            $data = DB::table('peminjaman')
                ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
                ->join('users', 'peminjaman.user_id', '=', 'users.id')
                ->select('peminjaman.*', 'users.name as user', 'buku.judul as buku', 'peminjaman.tanggal_peminjaman as tgl_pinjam', 'peminjaman.tanggal_pengembalian as jatuh_tempo')
                ->whereIn('peminjaman.status', ['selesai', 'dikembalikan'])
                ->orderBy('peminjaman.updated_at', 'desc')->get();
        } 
        elseif ($jenis == 'anggota') {
            $data = User::where('role', 'user')->orderBy('name', 'asc')->get();
        } 
        elseif ($jenis == 'petugas') {
            $data = User::where('role', 'petugas')->orderBy('name', 'asc')->get();
        }

        // Melempar data & parameter jenis ke view template clean-print HTML
        return view('admin.cetak_template', compact('data', 'jenis'));
    }
}