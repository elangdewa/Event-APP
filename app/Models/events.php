<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class events extends Model
{
    use HasFactory;

    protected $fillable = [
        'penyelenggara_id',
        'judul',
        'deskripsi',
        'lokasi',
        'waktu_mulai',
        'waktu_selesai'
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function penyelenggara()
    {
        return $this->belongsTo(User::class, 'penyelenggara_id');
    }
}
