<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PeminjamanApiController;
use App\Http\Controllers\Api\RuangController;
use App\Http\Controllers\Api\JadwalController;

// 🔹 Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 🔹 Protected routes (wajib login pakai token)
Route::middleware('auth:sanctum')->group(function () {

    // Authenticated user
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/profile', fn(Request $request) => $request->user());

    // 🔹 Jadwal reguler
    Route::get('/jadwal', [JadwalController::class, 'apiIndex']);

    // 🔹 Ruang
    Route::get('/ruang', [RuangController::class, 'index']);

    // 🔹 API khusus peminjam
    Route::prefix('peminjam')->group(function () {
        Route::get('/dashboard', [PeminjamanApiController::class, 'dashboard']);
        Route::post('/peminjaman', [PeminjamanApiController::class, 'store']);
        Route::get('/jadwal', [PeminjamanApiController::class, 'jadwal']);
        Route::get('/history', [PeminjamanApiController::class, 'history']);

        // 🔹 Tambahan baru: history khusus user login
        Route::get('/riwayat-saya', [PeminjamanApiController::class, 'riwayatSaya']);
    });
});
