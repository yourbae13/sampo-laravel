<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';
    protected $primaryKey = 'ID_Ulasan';
    public $timestamps = false;

    protected $fillable = [
        'ID_Pengguna',
        'ID_Wisata',
        'nama_wisata',
        'rating',
        'komentar',
        'foto',
        'video',
        'tanggal'
    ];
}
