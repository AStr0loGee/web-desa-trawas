<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('demografi_desas', function (Blueprint $table) {
            $table->id();
            $table->string('judul')->default('Data Demografi Desa');
            $table->float('luas_wilayah')->nullable(); // hektar
            $table->integer('jumlah_kk')->nullable();
            $table->integer('jumlah_penduduk')->nullable();
            $table->integer('jumlah_laki')->nullable();
            $table->integer('jumlah_perempuan')->nullable();
            $table->text('kelompok_umur')->nullable(); // bisa JSON atau teks deskriptif
            $table->integer('total_dusun')->nullable();
            $table->integer('total_rt')->nullable();
            $table->integer('total_rw')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demografi_desas');
    }
};
