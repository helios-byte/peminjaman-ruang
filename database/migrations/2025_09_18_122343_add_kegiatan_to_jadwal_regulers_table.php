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
    Schema::table('jadwal_regulers', function (Blueprint $table) {
        if (!Schema::hasColumn('jadwal_regulers', 'kegiatan')) {
            $table->string('kegiatan')->after('jam_selesai');
        }
    });
}

public function down()
{
    Schema::table('jadwal_regulers', function (Blueprint $table) {
        $table->dropColumn('kegiatan');
    });
}

};
