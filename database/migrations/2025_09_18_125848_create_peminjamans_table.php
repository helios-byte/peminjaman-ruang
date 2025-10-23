<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('ruang_id')->constrained()->onDelete('cascade');
        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->string('keperluan');
        $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
        $table->string('alasan_tolak')->nullable();
        $table->enum('repeat_type',['none','daily','weekly','monthly'])->default('none');
        $table->date('repeat_until')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::dropIfExists('peminjamans');
}

};
