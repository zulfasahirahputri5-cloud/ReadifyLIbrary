<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $table = 'borrowings';

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'status',
    ];

    // Relasi ke User (PENTING: Agar Dashboard tidak error)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Book (PENTING: Agar Dashboard tidak error)
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
} // <--- Pastikan ada kurung tutup ini di baris paling akhir