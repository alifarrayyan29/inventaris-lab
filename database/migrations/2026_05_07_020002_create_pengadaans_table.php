<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengadaan untuk mengajukan usulan pembelian barang/aset baru.
     */
    public function up(): void
    {
        Schema::create('pengadaans', function (Blueprint $table) {
            $table->id();

            // Siapa yang mengajukan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Untuk lab mana
            $table->foreignId('lokasi_id')->constrained('lokasis')->onDelete('cascade');

            // Data barang yang diajukan
            $table->string('nama_barang');
            $table->text('spesifikasi')->nullable();
            $table->unsignedInteger('jumlah')->default(1);
            $table->unsignedBigInteger('estimasi_harga')->default(0);
            $table->string('satuan')->default('unit');
            $table->text('alasan');
            $table->string('link_referensi')->nullable();

            // Status pengajuan & review admin
            $table->enum('status', [
                'menunggu',  // Baru diajukan, belum ditinjau
                'disetujui', // Admin ACC, menunggu realisasi pembelian
                'ditolak',   // Ditolak oleh admin
                'dibeli',    // Sedang dalam proses pembelian
                'selesai',   // Barang sudah sampai dan dimasukkan ke inventaris
            ])->default('menunggu');

            $table->unsignedBigInteger('harga_realisasi')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->date('tanggal_realisasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengadaans');
    }
};
