<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'ID_Pengguna';
    public $timestamps = false;
    
    protected $fillable = [
        'ID_Pengguna',
        'Nama_Pengguna',
        'NIK',
        'Tanggal_Lahir',
        'No_Telepon',
        'Email',
        'Password',
    ];

    protected $casts = [
        'Tanggal_Lahir' => 'date',
    ];

    /** Batas umur tiket dewasa: umur >= 12 tahun = Dewasa, < 12 tahun = Anak-anak. */
    public const UMUR_DEWASA = 12;
    public const KATEGORI_DEWASA = 1;
    public const KATEGORI_ANAK = 2;

    /** Profil wajib lengkap sebelum pengguna boleh memesan tiket. */
    public function profilLengkap(): bool
    {
        return filled($this->Nama_Pengguna) && filled($this->NIK) && filled($this->Tanggal_Lahir) && filled($this->No_Telepon);
    }

    /** Umur otomatis = selisih tahun penuh dari tanggal lahir sampai hari ini. */
    public function getUmurAttribute(): ?int
    {
        return $this->Tanggal_Lahir ? self::umurDari($this->Tanggal_Lahir) : null;
    }

    public static function umurDari($tanggalLahir): int
    {
        return \Carbon\Carbon::parse($tanggalLahir)->startOfDay()->diffInYears(today());
    }

    /** Kategori tiket ditentukan otomatis dari umur. */
    public static function kategoriDariUmur(int $umur): int
    {
        return $umur >= self::UMUR_DEWASA ? self::KATEGORI_DEWASA : self::KATEGORI_ANAK;
    }

    protected $hidden = [
        'Password',
    ];

    // ⚠️ YANG INI PASTIKAN ADA DAN BENAR!
    public function getAuthPassword()
    {
        return $this->Password; // Huruf besar 'P'
    }
}