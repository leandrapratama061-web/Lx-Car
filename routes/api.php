<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarApiController; // PENTING: Import Controller ini

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendaftarkan rute API.
| URL API akan otomatis diawali dengan prefix "/api".
|
*/

// Route bawaan Laravel (biarkan saja, untuk cek user login via token)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ==========================================
// ROUTE API PREMIUM CAR
// ==========================================

// 1. Ambil Semua Data Mobil
// Method: GET
// URL: http://127.0.0.1:8000/api/cars
Route::get('/cars', [CarApiController::class, 'index']);

// 2. Ambil Detail Satu Mobil berdasarkan ID
// Method: GET
// URL: http://127.0.0.1:8000/api/cars/{id}
// Contoh: http://127.0.0.1:8000/api/cars/1
Route::get('/cars/{id}', [CarApiController::class, 'show']);
