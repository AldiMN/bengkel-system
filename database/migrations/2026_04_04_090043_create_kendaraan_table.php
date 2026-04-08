<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemilik');
            $table->string('no_hp_pemilik');
            $table->string('no_polisi')->unique();
            $table->string('jenis_motor'); // Beat, NMAX, Vario, dll
            $table->string('merek');       // Honda, Yamaha, Kawasaki, dll
            $table->year('tahun')->nullable();
            $table->string('warna')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
