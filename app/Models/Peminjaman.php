<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'peminjaman'; // Sesuaikan dengan nama tabel di database kamu
    protected $guarded = [];

    // Relasi ke User (Agar Admin tau siapa yang pinjam)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Buku (Agar Admin tau buku apa yang dipinjam)
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}