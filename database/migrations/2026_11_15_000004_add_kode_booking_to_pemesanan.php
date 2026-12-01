<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kode booking mengelompokkan semua penumpang dalam satu pemesanan (untuk e-tiket).
 * Data lama diberi kode dari ID pemesanannya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->string('Kode_Booking', 12)->nullable()->after('ID_Pemesanan')->index();
        });
        DB::table('pemesanan')->whereNull('Kode_Booking')
            ->update(['Kode_Booking' => DB::raw("CONCAT('SMP', LPAD(ID_Pemesanan, 6, '0'))")]);
    }

    public function down(): void
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropIndex(['Kode_Booking']);
            $table->dropColumn('Kode_Booking');
        });
    }
};
