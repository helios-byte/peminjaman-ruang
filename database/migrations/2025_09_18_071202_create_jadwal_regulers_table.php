<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_regulers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruang_id')
                  ->constrained('ruangs')
                  ->onDelete('cascade'); // jika ruang dihapus, jadwal juga ikut terhapus
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('keterangan')->nullable(); // opsional, untuk catatan tambahan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_regulers');
    }
};
