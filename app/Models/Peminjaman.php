<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'ruang_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'status',
        'processed_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ruang()
{
    return $this->belongsTo(Ruang::class, 'ruang_id');
}
public function processedBy()
{
    return $this->belongsTo(User::class, 'processed_by');
}

}
