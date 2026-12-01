<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Data profil pengguna (wisatawan) yang wajib dilengkapi sebelum memesan tiket.
 * Nama lengkap memakai kolom Nama_Pengguna yang sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('NIK', 20)->nullable()->unique()->after('Nama_Pengguna');
            $table->unsignedTinyInteger('Umur')->nullable()->after('NIK');
            $table->string('No_Telepon', 20)->nullable()->after('Umur');
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropUnique(['NIK']);
            $table->dropColumn(['NIK', 'Umur', 'No_Telepon']);
        });
    }
};
