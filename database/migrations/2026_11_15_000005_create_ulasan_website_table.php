<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ulasan untuk website SAMPO (halaman "Ulas Kami"), berbeda dengan ulasan wisata (tabel ulasan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_website', function (Blueprint $table) {
            $table->increments('ID_Ulasan_Website');
            $table->unsignedInteger('ID_Pengguna')->nullable()->index();
            $table->string('Nama', 100);
            $table->text('Ulasan');
            $table->timestamp('Dibuat_Pada')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_website');
    }
};
