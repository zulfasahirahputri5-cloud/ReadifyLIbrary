<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi (Mass Assignment).
     * UPDATE: Menambahkan 'role', 'status', dan 'alamat' agar bisa disimpan ke database.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // Sudah benar
        'status', // Sudah benar untuk status petugas
        'alamat', // <-- PERBAIKAN UTAMA: Tambahkan ini agar alamat user tidak mental jadi null bray!
    ];

    /**
     * Atribut yang disembunyikan saat data dikonversi ke Array/JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', 
        ];
    }
}