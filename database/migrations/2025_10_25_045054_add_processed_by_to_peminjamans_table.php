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
    Schema::table('peminjamans', function (Blueprint $table) {
        $table->foreignId('processed_by')
            ->nullable()
            ->constrained('users')
            ->onDelete('set null');
    });
}


public function down()
{
    Schema::table('peminjamans', function (Blueprint $table) {
        $table->dropConstrainedForeignId('processed_by');
    });
}

};
