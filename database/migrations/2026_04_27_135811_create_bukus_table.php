<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('buku', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('penulis');
        $table->string('penerbit');
        $table->integer('tahun_terbit');
        $table->string('cover')->nullable(); 
        $table->unsignedBigInteger('kategori_id');
        $table->timestamps();

        // Opsional: Menghubungkan kategori_id dengan tabel kategori
        $table->foreign('kategori_id')->references('id')->on('kategori')->onDelete('cascade');
    });
}
};