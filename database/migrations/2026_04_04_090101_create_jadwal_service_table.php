<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_servis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_servis')->unique(); // SRV-20250401-001
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->onDelete('cascade');
            $table->foreignId('mekanik_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('tanggal_masuk');
            $table->time('jam_masuk')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('keluhan'); // keluhan pelanggan
            $table->text('catatan_mekanik')->nullable();
            $table->enum('status', ['menunggu', 'on_progress', 'selesai', 'batal'])->default('menunggu');
            $table->enum('jenis_servis', ['servis_rutin', 'ganti_part', 'servis_besar', 'tune_up', 'lainnya'])->default('servis_rutin');
            $table->decimal('biaya_jasa', 12, 0)->default(0);
            $table->decimal('biaya_part', 12, 0)->default(0);
            $table->decimal('total_biaya', 12, 0)->default(0);
            $table->boolean('sudah_bayar')->default(false);
            $table->foreignId('invoice_id')->nullable(); // link ke invoice setelah dibuat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_servis');
    }
};
