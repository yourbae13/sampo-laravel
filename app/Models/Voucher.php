<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Voucher extends Model
{
    use HasFactory;
    protected $table = 'voucher';
    protected $primaryKey = 'ID_Voucher';
    public $timestamps = false;
    protected $fillable = [
        'ID_Wisata',
        'Kode_Voucher',
        'Diskon_Persen',
        'Tanggal_Berlaku',
        'Tanggal_Kadaluarsa'
    ];

    public function wisata()
    {
        return $this->belongsTo(Wisata::class, 'ID_Wisata');
    }
}
