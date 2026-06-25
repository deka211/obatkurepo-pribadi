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
        Schema::create('pengadaan', function (Blueprint $table) {
    $table->id('id_pengadaan');

    $table->foreignId('id_admin')
          ->constrained('admin', 'id_admin')
          ->onDelete('cascade');

    $table->string('distributor');
    $table->date('tanggal_pengadaan');
    $table->decimal('total_biaya', 12, 2);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengadaan');
    }
};
