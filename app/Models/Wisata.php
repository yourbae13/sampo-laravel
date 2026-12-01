<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Wisata extends Model
{
    protected $table = 'wisata';
    protected $primaryKey = 'ID_Wisata';
    public $timestamps = false;
    
    protected $fillable = [
        'ID_Pengelola',
        'Nama_Wisata',
        'Deskripsi',
        'Kategori',
        'Harga_Tiket_Dewasa',
        'Harga_Tiket_Anak',
        'Jam_Operasional',
        'Gambar_Wisata',
        'Lokasi_Tempat',
        'status',
        'alasan_penolakan',
        'approved_at'
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // ✅ RELASI DENGAN VOUCHER
    public function vouchers()
    {
        return $this->hasMany(Voucher::class, 'ID_Wisata');
    }

    // ✅ RELASI DENGAN PENGELOLA
    public function pengelola()
    {
        return $this->belongsTo(PengelolaWisata::class, 'ID_Pengelola');
    }

    // ✅ RELASI DENGAN ADMIN YANG MENYETUJUI
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    // ✅ ACCESSOR UNTUK GAMBAR
    // ✅ PERBAIKI ACCESSOR UNTUK GAMBAR
public function getGambarUrlAttribute()
{
    if ($this->Gambar_Wisata) {
        // Perbaiki path: tambahkan 'wisata/'
        return asset('storage/wisata/' . $this->Gambar_Wisata);
    }
    
    // Fallback ke default
    $defaultPath = 'img/default-wisata.jpg';
    if (file_exists(public_path($defaultPath))) {
        return asset($defaultPath);
    }
    
    return 'https://via.placeholder.com/400x300?text=Wisata';
}

    // ✅ SCOPE UNTUK STATUS
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // ✅ METHOD STATUS
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }
}