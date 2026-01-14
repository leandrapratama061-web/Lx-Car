<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/katalog', [FrontController::class, 'katalog'])->name('katalog');

// Service Routes
Route::get('/paket-perawatan', [FrontController::class, 'servicePaket'])->name('service.paket');
Route::get('/booking-service', [FrontController::class, 'bookingService'])->name('service.booking');
Route::post('/booking-store', [FrontController::class, 'storeBooking'])->name('booking.store');

// Bantuan Routes
Route::get('/fasilitas', [FrontController::class, 'helpFasilitas'])->name('help.fasilitas');
Route::get('/lokasi', [FrontController::class, 'helpLokasi'])->name('help.lokasi');
Route::get('/garansi', [FrontController::class, 'helpGaransi'])->name('help.garansi');
Route::get('/pusat-bantuan', [FrontController::class, 'helpUmum'])->name('help.umum');

// Jalur untuk melihat detail mobil secara spesifik
Route::get('/mobil/{id}', [FrontController::class, 'show'])->name('car.show');

Route::post('/upload-bukti/{id}', [FrontController::class, 'uploadProof'])->name('order.upload');

Route::get('/admin/laporan', [TransactionController::class, 'laporan'])->name('admin.laporan');

Route::get('/admin/grafik-penjualan', [TransactionController::class, 'grafik'])->name('admin.grafik');

Route::get('/pesanan/download/{id}', [FrontController::class, 'downloadInvoice'])->name('order.download');

Route::get('/bantuan/lokasi-dealer', [App\Http\Controllers\FrontController::class, 'lokasiDealer'])->name('bantuan.lokasi');

Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');

Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');

Route::get('/bantuan/hubungi-kami', [App\Http\Controllers\FrontController::class, 'hubungiKami'])->name('bantuan.hubungi');

Route::get('/bantuan/panduan-pembelian', [App\Http\Controllers\FrontController::class, 'panduanPembelian'])->name('bantuan.panduan');

// Auth Routes
Route::middleware('auth')->group(function () {
    Route::get('/checkout/{id}', [FrontController::class, 'checkout'])->name('checkout');

    // Admin Routes
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
        Route::resource('cars', CarController::class);
        Route::resource('transactions', TransactionController::class);
    });
    Route::middleware('auth')->group(function () {
        Route::get('/riwayat-pesanan', [FrontController::class, 'riwayat'])->name('order.history');
    });
    Route::middleware('auth')->group(function () {
        Route::get('/pesanan/detail/{id}', [FrontController::class, 'showOrder'])->name('order.show');
    });
    Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::patch('/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

    Route::get('/cek-data', function () {
        return \App\Models\Transaction::all();
    });
    Route::middleware('auth')->group(function () {
        // Rute Profil (Memperbaiki error Route [profile.edit] not defined)
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        // Rute Service (Memperbaiki error Route [booking.index] not defined)
        Route::get('/service/booking', [ServiceController::class, 'bookingIndex'])->name('booking.index');
        Route::get('/service/paket-perawatan', [ServiceController::class, 'paketIndex'])->name('paket.index');
    });
    Route::middleware('auth')->group(function () {
        // Perbaikan Rute Profil
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

        // Perbaikan Rute Service & Paket
        Route::get('/service/booking', [ServiceController::class, 'bookingIndex'])->name('booking.index');
        Route::get('/service/paket-perawatan', [ServiceController::class, 'paketIndex'])->name('paket.index');
    });
});


require __DIR__ . '/auth.php';
