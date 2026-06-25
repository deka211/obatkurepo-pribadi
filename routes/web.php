<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\deliveryController;
use App\Http\Controllers\keluhanController;
use App\Http\Controllers\obatController;
use App\Http\Controllers\pasienController;
use App\Http\Controllers\pengadaanController;
use App\Http\Controllers\promoController;
use App\Http\Controllers\pengaturanakunController;
use App\Http\Controllers\TransactionController;

// Landing Page
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'processLogin'])->name('login.process');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [adminController::class, 'index'])->name('dashboard');

// Pengadaan
Route::get('/inputpengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
Route::post('/inputpengadaan', [PengadaanController::class, 'store'])->name('pengadaan.store');
Route::get('/inputpengadaan/{id}/edit', [PengadaanController::class, 'edit'])->name('pengadaan.edit');
Route::put('/inputpengadaan/{id}', [PengadaanController::class, 'update'])->name('pengadaan.update');
Route::delete('/inputpengadaan/{id}', [PengadaanController::class, 'destroy'])->name('pengadaan.destroy');


// Monitgorin Stok Obat - menggunakan obatController
Route::get('/monitoringstok', [obatController::class, 'index'])->name('monitoringstok');
Route::post('/monitoringstok', [obatController::class, 'store'])->name('monitoringstok.store');
Route::get('/monitoringstok/{id}/edit', [obatController::class, 'edit'])->name('monitoringstok.edit');
Route::put('/monitoringstok/{id}', [obatController::class, 'update'])->name('monitoringstok.update');
Route::delete('/monitoringstok/{id}', [obatController::class, 'destroy'])->name('monitoringstok.destroy');

// Validasi Pengiriman
/* tampil tabel validasi */
Route::get('/validasipengiriman', [DeliveryController::class, 'index'])
    ->name('validasipengiriman');
/* form tambah pesanan */
Route::get('/delivery/create', [DeliveryController::class, 'create'])
    ->name('delivery.create');
/* simpan pesanan */
Route::post('/delivery', [DeliveryController::class, 'store'])
    ->name('delivery.store');
Route::patch('/delivery/{id}/status', [DeliveryController::class, 'updateStatus'])
    ->name('delivery.updateStatus');    

// Promo
Route::get('/halamanpromo', [promoController::class, 'index'])->name('halamanpromo');
Route::post('/promo/store', [promoController::class, 'store'])->name('promo.store');


// Keluhan
Route::get('/keluhan', [keluhanController::class, 'index'])->name('keluhan');

// Pengaturan Akun
Route::middleware('auth:admin')->group(function () {
    Route::get('/pengaturanakun', [pengaturanakunController::class, 'index'])->name('pengaturanakun');
    Route::post('/pengaturanakun', [pengaturanakunController::class, 'store'])->name('pengaturanakun.store');
    Route::put('/pengaturanakun/{id}', [pengaturanakunController::class, 'update'])->name('pengaturanakun.update');
    Route::delete('/pengaturanakun/{id}', [pengaturanakunController::class, 'destroy'])->name('pengaturanakun.destroy');
});



Route::middleware('auth')->group(function () {
    Route::get('/transactions',          [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/checkout', [TransactionController::class, 'checkout'])->name('transactions.checkout');
    Route::post('/transactions/checkout',[TransactionController::class, 'processCheckout'])->name('transactions.processCheckout');
    Route::get('/transactions/finish',   [TransactionController::class, 'finish'])->name('transactions.finish');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
});
