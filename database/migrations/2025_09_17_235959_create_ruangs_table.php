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
    Schema::create('ruangs', function (Blueprint $table) {
        $table->id();
        $table->string('nama_ruang');
        $table->string('lokasi')->nullable();
        $table->integer('kapasitas')->default(0);
        $table->string('status')->default('tersedia');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruangs');
    }
};
