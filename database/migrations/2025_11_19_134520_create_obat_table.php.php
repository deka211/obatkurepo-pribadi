<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->id('id_obat');
            $table->string('nama_obat');
            $table->integer('stok_tersedia'); // GANTI NAMA JADI stok_tersedia
            $table->integer('stok_minimum')->default(10); // TAMBAH INI
            $table->string('jenis_obat')->default('Kapsul'); // TAMBAH INI (gajeninti nama jadi s_obat)
            $table->date('tanggal_kedaluarsa');
            $table->enum('status_stok', ['Aman', 'Menipis', 'Habis'])->default('Aman'); // TAMBAH INI
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};