<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel ini mencatat setiap perpindahan unit barang antar lab/lokasi.
     * Diisi otomatis saat super_admin memindahkan unit via Action di Filament.
     */
    public function up(): void
    {
        Schema::create('riwayat_lokasis', function (Blueprint $table) {
            $table->id();

            // Unit barang mana yang dipindahkan
            $table->foreignId('unit_barang_id')->constrained('unit_barangs')->onDelete('cascade');

            // Dari mana dan ke mana
            $table->foreignId('lokasi_asal_id')->constrained('lokasis')->onDelete('cascade');
            $table->foreignId('lokasi_tujuan_id')->constrained('lokasis')->onDelete('cascade');

            // Siapa yang memindahkan (harus super_admin)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->date('tanggal_pindah');
            $table->text('alasan')->nullable(); // Alasan pemindahan

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_lokasis');
    }
};
