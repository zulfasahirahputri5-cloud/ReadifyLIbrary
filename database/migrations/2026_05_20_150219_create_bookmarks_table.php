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
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            
            // Kolom foreign key yang menghubungkan ke tabel 'users'
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Kolom foreign key yang menghubungkan ke tabel 'buku'
            // Catatan: Pastikan nama tabel buku di database kamu memang 'buku' ya bray!
            $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};