<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\JadwalRegulerController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\RedirectIfAuthenticated;
/*
|--------------------------------------------------------------------------
| PROFILE & PASSWORD
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/ubah-password', [PasswordController::class, 'edit'])->name('password.change');
    Route::post('/ubah-password', [PasswordController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| AUTH (Login, Register, Logout)
|--------------------------------------------------------------------------
*/


Route::middleware([RedirectIfAuthenticated::class])->group(function () {
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', fn() => view('auth.register'));
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout tetap bisa diakses oleh yang sudah login
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT SESUAI ROLE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) return redirect()->route('login');

    return match ($user->role ?? 'peminjam') {
        'admin' => redirect()->route('admin.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default => redirect()->route('peminjam.dashboard'),
    };
})->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

        // Realtime search
        Route::get('/search', [PeminjamanController::class, 'search'])->name('admin.search');

        // Kelola data master
        Route::resource('ruang', RuangController::class);
        Route::resource('jadwal_reguler', JadwalRegulerController::class);
        Route::resource('users', UserController::class)->except(['show']);

        // Peminjaman & history
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.admin.index');
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.admin.approve');
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.admin.reject');
        Route::get('/history', [PeminjamanController::class, 'history'])->name('peminjaman.admin.history');
    });
});

/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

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

/*
|--------------------------------------------------------------------------
| PEMINJAM
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':peminjam'])
    ->prefix('peminjam')
    ->name('peminjam.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('dashboard');

    // Search (untuk ajax)
    Route::get('/search', [PeminjamanController::class, 'search'])->name('search');

    // Peminjaman (CRUD)
    Route::get('/peminjaman', [PeminjamanController::class, 'indexPeminjam'])->name('peminjaman.index');
    Route::get('/ajukan/{ruang_id?}', [PeminjamanController::class, 'ajukan'])->name('ajukan');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // History peminjam
    Route::get('/history', [PeminjamController::class, 'history'])->name('history');

   Route::get('/jadwal-booking', [PeminjamController::class, 'jadwalBooking'])->name('jadwal_booking');
   Route::get('/jadwal-reguler', [JadwalRegulerController::class, 'jadwalPeminjam'])
    ->name('jadwal_reguler')
    ->middleware('auth');

    Route::get('/peminjam/jadwal/search', [JadwalRegulerController::class, 'searchJadwal'])->name('searchJadwal');
});

/*
|--------------------------------------------------------------------------
| LAPORAN (Admin + Petugas)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin,petugas'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/generate', [LaporanController::class, 'generate'])->name('laporan.generate');
});
