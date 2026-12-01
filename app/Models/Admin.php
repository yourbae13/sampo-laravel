<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admin';
    protected $primaryKey = 'ID_Admin';
    public $timestamps = false;
    
    protected $fillable = [
        'Nama_Admin',
        'Email',
        'Password',
    ];

    protected $hidden = [
        'Password',
    ];

    // ⚠️ YANG INI PASTIKAN ADA DAN BENAR!
    public function getAuthPassword()
    {
        return $this->Password; // Huruf besar 'P'
    }
}