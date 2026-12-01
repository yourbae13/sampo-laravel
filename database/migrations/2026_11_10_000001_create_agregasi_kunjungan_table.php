<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel 3.18 agregasi_kunjungan — hasil agregasi transaksi per periode
 * yang dikelola oleh modul analisis tren.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agregasi_kunjungan', function (Blueprint $table) {
            $table->increments('ID_Agregasi');
            $table->enum('Jenis_Periode', ['harian', 'mingguan', 'bulanan']);
            $table->date('Tanggal_Mulai');
            $table->date('Tanggal_Akhir');
            $table->integer('Jumlah_Transaksi')->default(0);
            $table->integer('Jumlah_Tiket')->default(0);
            $table->bigInteger('Total_Pendapatan')->default(0);
            $table->dateTime('Dihitung_Pada');
            $table->integer('ID_Wisata');

            $table->unique(['ID_Wisata', 'Jenis_Periode', 'Tanggal_Mulai'], 'agregasi_unik');
            $table->index('ID_Wisata');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agregasi_kunjungan');
    }
};
