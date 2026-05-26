<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    // 1. Definisikan nama tabel jika jamak/berbeda (opsional, tapi aman untuk jaga-jaga)
    protected $table = 'bookmarks';

    // 2. Mass assignment agar field bisa diisi massal saat disave
    protected $fillable = [
        'user_id',
        'buku_id',
    ];

    /**
     * 🟩 RELASI KE MODEL USER
     * Hubungan: Banyak data bookmark dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 🟩 RELASI KE MODEL BUKU
     * Hubungan: Banyak data bookmark mengarah ke satu Buku
     * Catatan: Pastikan nama class model buku kamu adalah 'Buku'
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}