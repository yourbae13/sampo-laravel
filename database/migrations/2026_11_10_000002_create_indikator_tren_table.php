<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel 3.19 indikator_tren — indikator tren per periode agregasi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indikator_tren', function (Blueprint $table) {
            $table->increments('ID_Indikator');
            $table->decimal('Pertumbuhan_Persen', 7, 2)->nullable();
            $table->decimal('Rata_Rata_Bergerak', 12, 2)->default(0);
            $table->integer('Peringkat');
            $table->tinyInteger('Periode_Puncak')->default(0);
            $table->unsignedInteger('ID_Agregasi');

            $table->foreign('ID_Agregasi')
                ->references('ID_Agregasi')->on('agregasi_kunjungan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indikator_tren');
    }
};
