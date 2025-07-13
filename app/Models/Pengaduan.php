<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'tujuan',
        'prodi',
        'bukti',
        'status',
        'tanggapan',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
