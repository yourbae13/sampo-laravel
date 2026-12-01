<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Profil menyimpan tanggal lahir; umur dihitung otomatis (tanggal lahir s/d hari ini).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->date('Tanggal_Lahir')->nullable()->after('NIK');
        });
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn('Umur');
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->unsignedTinyInteger('Umur')->nullable()->after('NIK');
            $table->dropColumn('Tanggal_Lahir');
        });
    }
};
