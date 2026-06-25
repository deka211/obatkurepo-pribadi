<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\TransactionController;


#API Routes


Route::middleware('api')->group(function () {

    // =====================
    // ADMIN
    // =====================
    Route::apiResource('admin', AdminController::class)->where([
        'admin' => '[0-9]+',
    ]);

    // =====================
    // PROMO
    // =====================
    Route::prefix('promo')->group(function () {
        Route::get('/active', [PromoController::class, 'activePromos']);
    });

    Route::apiResource('promo', PromoController::class)->where([
        'promo' => '[0-9]+',
    ]);

    // =====================
    // PASIEN
    // =====================
    Route::apiResource('pasien', PasienController::class)->where([
        'pasien' => '[0-9]+',
    ]);

    // =====================
    // OBAT
    // =====================
    Route::prefix('obat')->group(function () {
        Route::get('/low-stock', [ObatController::class, 'lowStock']);
        Route::get('/expiring', [ObatController::class, 'expiring']);
    });

    Route::apiResource('obat', ObatController::class)->where([
        'obat' => '[0-9]+',
    ]);

    // =====================
    // PENGADAAN
    // =====================
    Route::apiResource('pengadaan', PengadaanController::class)->where([
        'pengadaan' => '[0-9]+',
    ]);

    // =====================
    // DELIVERY
    // =====================
    Route::prefix('delivery')->group(function () {
        Route::get('/status/{status}', [DeliveryController::class, 'byStatus']);
        Route::put('/{id}/status', [DeliveryController::class, 'updateStatus'])
            ->where('id', '[0-9]+');
    });

    Route::apiResource('delivery', DeliveryController::class)->where([
        'delivery' => '[0-9]+',
    ]);

    // =====================
    // KELUHAN
    // =====================
    Route::prefix('keluhan')->group(function () {
        Route::get('/pending', [KeluhanController::class, 'pending']);
        Route::get('/my/{id_pasien}', [KeluhanController::class, 'myKeluhan']);
        Route::put('/{id}/status', [KeluhanController::class, 'updateStatus'])
            ->where('id', '[0-9]+');
    });

    Route::apiResource('keluhan', KeluhanController::class)->where([
        'keluhan' => '[0-9]+',
    ]);

    

Route::post('/midtrans/notification', [TransactionController::class, 'notification']);

});