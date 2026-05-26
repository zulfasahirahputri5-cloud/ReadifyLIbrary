<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku'; 

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'cover',
        'kategori_id',
        'deskripsi' // <-- UPDATE UTAMA: Menambahkan deskripsi agar diizinkan masuk ke database bray!
    ];

    /**
     * Relasi ke Model Kategori
     * Kita gunakan nama 'kategori' agar sesuai dengan UserController kamu
     */
    public function kategori()
    {
        // Panggil Kategori::class (sesuai nama file yang baru kamu buat)
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * 🟩 TAMBAHKAN INI (OPSIONAL TAPI REKOMENDASI):
     * Relasi ke Model Bookmark
     * Hubungan: Satu buku bisa disimpan/dibookmark oleh banyak user
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class, 'buku_id');
    }
}