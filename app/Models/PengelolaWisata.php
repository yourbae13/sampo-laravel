<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PengelolaWisata extends Authenticatable
{
     use Notifiable;
    protected $table = 'pengelola_wisata';
    protected $primaryKey = 'ID_Pengelola';
    public $timestamps = false;

    protected $fillable = [
        'Nama_Pengelola',
        'Email',
        'Password',
        'NIP'
    ];

    protected $hidden = ['Password'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}
