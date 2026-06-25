<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('order_id')->unique();
            $table->string('snap_token')->nullable();
            $table->string('item_name');
            $table->integer('quantity')->default(1);
            $table->bigInteger('amount');
            $table->enum('status', [
                'pending','settlement','capture',
                'cancel','expire','deny','refund',
            ])->default('pending');
            $table->string('payment_type')->nullable();
            $table->string('payment_bank')->nullable();
            $table->string('va_number')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->json('midtrans_response')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};