<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PeminjamanApiController;
use App\Http\Controllers\Api\RuangController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', function (Request $request) {
        return $request->user();
    });



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamanApiController::class, 'dashboard']);
    Route::post('/peminjam/peminjaman', [PeminjamanApiController::class, 'store']);
    Route::get('/peminjam/jadwal', [PeminjamanApiController::class, 'jadwal']);
    Route::get('/peminjam/history', [PeminjamanApiController::class, 'history']);
Route::middleware('auth:sanctum')->get('/ruang', [RuangController::class, 'index']);

});

});

