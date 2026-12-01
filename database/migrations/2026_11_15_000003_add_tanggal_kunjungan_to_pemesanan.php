<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tanggal kunjungan dipilih pengguna saat memesan (tidak harus hari ini).
 * Data lama: tanggal kunjungan diisi sama dengan tanggal pemesanan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->date('Tanggal_Kunjungan')->nullable()->after('Tanggal_Pemesanan');
        });
        DB::table('pemesanan')->whereNull('Tanggal_Kunjungan')->update(['Tanggal_Kunjungan' => DB::raw('Tanggal_Pemesanan')]);
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn('Tanggal_Kunjungan');
        });
    }
};
