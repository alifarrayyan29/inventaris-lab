<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel ini menyimpan setiap unit fisik dari barang bertipe 'aset'.
     * Contoh: Barang "AC" (template) → unit AC-LAB1-001, AC-LAB1-002
     */
    public function up(): void
    {
        Schema::create('unit_barangs', function (Blueprint $table) {
            $table->id();

            // Relasi ke template barang
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');

            // Lokasi TERKINI unit ini (akan diupdate saat dipindahkan)
            $table->foreignId('lokasi_id')->constrained('lokasis')->onDelete('cascade');

            // Identitas unik tiap unit fisik
            $table->string('kode_unit')->unique(); // Contoh: AC-LAB1-001
            $table->string('nomor_seri')->nullable(); // Nomor seri dari vendor/pabrik

            // Status kondisi per unit (bukan per jenis barang)
            $table->enum('kondisi', ['normal', 'rusak', 'perbaikan'])->default('normal');

            $table->date('tanggal_pengadaan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_barangs');
    }
};
