<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pastikan panjang default string tidak melebihi batas MySQL
        Schema::defaultStringLength(191);

        // Hindari error foreign key saat migrasi (tetap panggil jika tersedia)
        try {
            Schema::disableForeignKeyConstraints();
            Schema::enableForeignKeyConstraints();
        } catch (\Throwable $e) {
            // Ignore — some environments may not support toggling or DB not ready yet
        }

        // Share common data to views safely. Wrap DB access so artisan commands
        // (migrate, etc.) won't fail when tables are not yet created.
        try {
            if (Schema::hasTable('ruangs')) {
                $ruangs = \App\Models\Ruang::all();
                view()->share('ruangs', $ruangs);
            }

            if (Schema::hasTable('jadwal_regulers')) {
                $jadwals = \App\Models\JadwalReguler::with('ruang')->get();
                view()->share('jadwals', $jadwals);
            }
        } catch (\Throwable $e) {
            // ignore — helpful during migrations or when DB not ready
        }
    }
}
