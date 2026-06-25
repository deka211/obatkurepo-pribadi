<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pengadaan', function (Blueprint $table) {
    $table->id('id_detail_pengadaan');
    $table->unsignedBigInteger('id_pengadaan');

    $table->string('nama_obat');
    $table->integer('stok');
    $table->decimal('jumlah_biaya', 12, 2);
    $table->date('tanggal_masuk');
    $table->date('tanggal_kedaluwarsa');

    $table->timestamps();

    $table->foreign('id_pengadaan')
          ->references('id_pengadaan')
          ->on('pengadaan')
          ->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengadaan');
    }
};
