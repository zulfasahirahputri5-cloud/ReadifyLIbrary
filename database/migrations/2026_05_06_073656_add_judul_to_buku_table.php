<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            // Kita tambahkan kolom yang belum ada di phpMyAdmin kamu
            // Pastikan kolom 'judul' sudah ada sebelumnya di DB
            $table->string('penulis')->after('judul')->nullable();
            $table->string('penerbit')->after('penulis')->nullable();
            $table->integer('tahun_terbit')->after('penerbit')->nullable();
            $table->string('cover')->after('tahun_terbit')->nullable();
            $table->unsignedBigInteger('kategori_id')->after('cover')->nullable();
        });
    }

    public function down(): void
    {
        // Dikosongkan sementara untuk menghindari error "Can't DROP COLUMN" saat rollback
    }
};