<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama tabel di database sesuai konfigurasi kamu
    protected $table = 'kategori'; 

    // Mengizinkan mass assignment untuk semua kolom
    protected $guarded = [];

    /**
     * 🟩 UPDATE RELASI KE MODEL BUKU
     * Hubungan: Satu kategori memiliki banyak Buku.
     * Catatan: Tambahkan 'kategori_id' sebagai parameter kedua agar Laravel tahu 
     * foreign key yang kamu gunakan di tabel 'buku'.
     */
    public function buku()
    {
        return $this->hasMany(Buku::class, 'kategori_id');
    }
}