<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\JadwalRegulerController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamController;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', fn() => view('auth.register'));
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Generic dashboard route: redirect to role-specific dashboard when called
Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role ?? 'peminjam') {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default => redirect()->route('peminjam.dashboard'),
    };
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| DASHBOARD (per role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

    // Kelola data (admin)
    Route::resource('ruang', RuangController::class);
    Route::resource('jadwal_reguler', JadwalRegulerController::class);
    Route::resource('users', UserController::class)->except(['show']);

    // Peminjaman & history
    Route::prefix('admin')->group(function () {
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('admin.peminjaman.index');
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('admin.peminjaman.approve');
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('admin.peminjaman.reject');
        Route::get('/history', [PeminjamanController::class, 'history'])->name('admin.peminjaman.history');
    });
});

Route::middleware(['auth', RoleMiddleware::class . ':petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');
    
    // Peminjaman routes
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::get('/history', [PeminjamanController::class, 'history'])->name('history');
    
    // Jadwal routes
    Route::get('/jadwal', [JadwalRegulerController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalRegulerController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [JadwalRegulerController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{id}/edit', [JadwalRegulerController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{id}', [JadwalRegulerController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{id}', [JadwalRegulerController::class, 'destroy'])->name('jadwal.destroy');
});

Route::middleware(['auth', RoleMiddleware::class . ':peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('dashboard');
    
    // Peminjaman routes
    Route::get('/peminjaman', [PeminjamController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/ajukan', [PeminjamController::class, 'ajukan'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/history', [PeminjamController::class, 'history'])->name('history');
    
    // Jadwal
    Route::get('/jadwal-reguler', [PeminjamController::class, 'lihatJadwal'])->name('jadwal_reguler');
});
