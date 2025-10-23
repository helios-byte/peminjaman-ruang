<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // tambahkan kolom role di bawah kolom password
            $table->enum('role', ['admin', 'petugas', 'peminjam'])
                  ->default('peminjam')
                  ->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // pastikan bisa rollback tanpa error
            $table->dropColumn('role');
        });
    }
};
