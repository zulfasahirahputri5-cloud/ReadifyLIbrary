<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku; // <-- UPDATE 1: Menyesuaikan dengan nama Model 'Buku' milik lu bray

class bukucontroller extends Controller
{
    // Menampilkan semua buku (campuran) di halaman Home
    public function index()
    {
        $books = Buku::all(); 
        return view('home', compact('books'));
    }

    // Menampilkan hanya Novel
    public function novel()
    {
        $books = Buku::where('kategori', 'novel')->get();
        return view('novel', compact('books'));
    }

    // Menampilkan hanya Buku Jurusan
    public function jurusan()
    {
        $books = Buku::where('kategori', 'jurusan')->get();
        return view('jurusan', compact('books'));
    }

    // Menampilkan hanya Buku Pelajaran
    public function pelajaran()
    {
        $books = Buku::where('kategori', 'pelajaran')->get();
        return view('pelajaran', compact('books'));
    }

    // Fungsi untuk menampilkan detail buku berdasarkan ID
    public function show($id)
    {
        // Mencari data buku, jika tidak ada akan otomatis muncul error 404
        $book = Buku::findOrFail($id);
        
        // Logika untuk menentukan view detail mana yang dibuka
        // Pastikan nama file .blade.php kamu sesuai dengan string di bawah ini
        if ($book->kategori == 'novel') {
            return view('detailnovel', compact('book'));
        }
        
        if ($book->kategori == 'pelajaran') {
            return view('detailpelajaran', compact('book'));
        }
        
        if ($book->kategori == 'jurusan') {
            return view('jurusandetail', compact('book'));
        }
        
        // Jika tidak masuk kategori di atas, gunakan view general
        return view('detailbuku', compact('book'));
    }

    /**
     * UPDATE 2: Fungsi store khusus untuk memproses Form Admin (buku_tambah.blade.php)
     */
    public function store(Request $request)
    {
        // Validasi input form, 'deskripsi' dibuat nullable (boleh kosong)
        $request->validate([
            'judul'        => 'required|string|max:255',
            'kategori_id'  => 'required',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'deskripsi'    => 'nullable|string', // Validasi deskripsi baru
            'cover'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Proses upload file cover jika ada
        $namaCover = null;
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $namaCover = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('covers'), $namaCover);
        }

        // Simpan data buku seutuhnya ke database tabel 'buku'
        Buku::create([
            'judul'        => strip_tags($request->judul),
            'kategori_id'  => $request->kategori_id,
            'penulis'      => strip_tags($request->penulis),
            'penerbit'     => strip_tags($request->penerbit),
            'tahun_terbit' => $request->tahun_terbit,
            'cover'        => $namaCover,
            'deskripsi'    => strip_tags($request->deskripsi), // Mengamankan & menyimpan sinopsis buku
        ]);

        // Mengarahkan kembali ke halaman kelola buku milik admin dengan alert sukses
        return redirect()->route('admin.buku')->with('success', 'Buku baru berhasil ditambahkan!');
    }
}