<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_invoice')->unique(); // INV-20250401-001
            $table->foreignId('jadwal_servis_id')->constrained('jadwal_servis')->onDelete('cascade');
            $table->foreignId('kendaraan_id')->constrained('kendaraan');
            $table->foreignId('dibuat_oleh')->constrained('users');
            $table->date('tanggal_invoice');
            $table->json('detail_layanan'); // [{layanan, qty, harga, keterangan}]
            $table->decimal('subtotal', 12, 0)->default(0);
            $table->decimal('diskon', 12, 0)->default(0);
            $table->decimal('total', 12, 0)->default(0);
            $table->boolean('sudah_bayar')->default(false);
            $table->string('ttd_pelanggan')->nullable(); // path file tanda tangan
            $table->timestamps();
        });

        // Tambah sparepart jika modul aktif
        Schema::create('spareparts', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(5);
            $table->decimal('harga_beli', 12, 0)->default(0);
            $table->decimal('harga_jual', 12, 0)->default(0);
            $table->string('satuan')->default('pcs');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('spareparts');
        Schema::dropIfExists('invoices');
    }
};
