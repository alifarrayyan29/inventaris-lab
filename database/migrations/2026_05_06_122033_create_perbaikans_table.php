<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Perbaikan kini diikat ke unit_barang (unit fisik spesifik),
     * bukan ke barang (template). Ini memungkinkan tracking per unit.
     */
    public function up(): void
    {
        Schema::create('perbaikans', function (Blueprint $table) {
            $table->id();

            // FK ke unit fisik spesifik (bukan ke template barang)
            $table->foreignId('unit_barang_id')->constrained('unit_barangs')->onDelete('cascade');

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Siapa yang lapor

            $table->date('tanggal_rusak');
            $table->date('tanggal_selesai')->nullable(); // Kosong jika belum selesai
            $table->integer('biaya')->nullable()->default(0);

            $table->enum('status_perbaikan', ['menunggu', 'proses', 'selesai'])->default('menunggu');
            $table->text('keluhan'); // Deskripsi kerusakan dari pelapor

            // Catatan dari teknisi setelah selesai memperbaiki
            $table->text('keterangan_teknisi')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikans');
    }
};
