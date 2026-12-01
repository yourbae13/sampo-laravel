<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pemesanan extends Model
{
    use HasFactory;
    protected $table = 'pemesanan';
    protected $primaryKey = 'ID_Pemesanan';
    public $timestamps = false;
    protected $fillable = [
        'ID_Wisata',
        'Tanggal_Pemesanan',
        'Tanggal_Kunjungan',
        'Jumlah_Tiket',
        'Total_Harga'
    ];

    /** Kode booking unik, contoh: SMP7K2Q9XA (tanpa huruf/angka yang mirip: 0,O,1,I). */
    public static function buatKodeBooking(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $kode = 'SMP';
            for ($i = 0; $i < 7; $i++) {
                $kode .= $chars[random_int(0, strlen($chars) - 1)];
            }
        } while (\Illuminate\Support\Facades\DB::table('pemesanan')->where('Kode_Booking', $kode)->exists());

        return $kode;
    }

    /** Tanggal kunjungan bisa dipilih dari hari ini sampai N hari ke depan. */
    public const MAKS_HARI_KE_DEPAN = 90;

    public static function batasKunjungan(): array
    {
        return [today(), today()->addDays(self::MAKS_HARI_KE_DEPAN)];
    }

    /** Ulasan baru bisa diisi H+1 setelah tanggal kunjungan. */
    public static function ulasanDibukaPada($tanggalKunjungan): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($tanggalKunjungan)->startOfDay()->addDay();
    }

    public static function bisaDiulas($tanggalKunjungan): bool
    {
        return $tanggalKunjungan && today()->gte(self::ulasanDibukaPada($tanggalKunjungan));
    }

    public function wisata()
    {
        return $this->belongsTo(Wisata::class, 'ID_Wisata');
    }
}
