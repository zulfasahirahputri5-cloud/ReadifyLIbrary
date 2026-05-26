<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('penulis');
        $table->text('deskripsi')->nullable();
        $table->string('gambar')->nullable(); // Untuk simpan link/nama file cover
        
        // Ini kuncinya: kita pakai ENUM untuk membedakan jenis buku
        $table->enum('kategori', ['novel', 'jurusan', 'pelajaran']);
        
        $table->timestamps();
    });
}
};
