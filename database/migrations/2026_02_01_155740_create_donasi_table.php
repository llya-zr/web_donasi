<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel donatur
            $table->foreignId('donatur_id')->constrained('donatur')->onDelete('cascade');
            // Foreign Key ke tabel kategori_donasi
            $table->foreignId('kategori_id')->constrained('kategori_donasi')->onDelete('cascade');
            
            $table->integer('nominal');
            $table->text('pesan');
            $table->date('tanggal_donasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi');
    }
};