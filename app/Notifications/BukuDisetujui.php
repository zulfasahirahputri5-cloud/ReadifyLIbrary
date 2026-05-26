<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BukuDisetujui extends Notification
{
    use Queueable;

    protected $peminjaman;

    // Menerima data peminjaman dari controller
    public function __construct($peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }

    // Tentukan bahwa kita ingin menyimpan notifikasi ini ke 'database'
    public function via($notifiable)
    {
        return ['database'];
    }

    // Data yang akan disimpan ke dalam kolom 'data' berbentuk JSON
    public function toArray($notifiable)
    {
        return [
            'peminjaman_id' => $this->peminjaman->id,
            'buku'          => $this->peminjaman->buku, // Sesuaikan dengan nama field di tabelmu
            'pesan'         => "Peminjaman buku '" . $this->peminjaman->buku . "' telah disetujui oleh petugas!",
            'waktu'         => now()->format('d M Y H:i'),
        ];
    }
}