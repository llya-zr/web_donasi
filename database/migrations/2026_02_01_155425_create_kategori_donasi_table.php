<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_donasi', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('nama_kategori');
            $table->text('deskripsi');
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_donasi');
    }
};