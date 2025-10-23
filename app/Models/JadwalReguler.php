<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalReguler extends Model
{
    protected $fillable = [
        'ruang_id', 'hari', 'jam_mulai', 'jam_selesai', 'kegiatan'
    ];

    public function ruang()
    {
        return $this->belongsTo(Ruang::class);
    }
}
