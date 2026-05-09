<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel peminjaman untuk melacak aset yang keluar dari lab sementara.
     */
    public function up(): void
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();

            // Unit barang yang dipinjam
            $table->foreignId('unit_barang_id')->constrained('unit_barangs')->onDelete('cascade');

            // Admin/pengurus yang menginput transaksi ini
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Data peminjam
            $table->string('nama_peminjam');
            $table->string('identitas_peminjam'); // NIM / NIP / ID
            $table->enum('jenis_peminjam', ['mahasiswa', 'dosen', 'staff', 'lainnya'])->default('mahasiswa');
            $table->string('kontak')->nullable(); // No HP / WA

            // Keperluan & waktu
            $table->text('keperluan')->nullable();
            $table->date('tanggal_pinjam');
            $table->date('batas_kembali');
            $table->date('tanggal_kembali')->nullable();

            // Status & kondisi saat kembali
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->text('catatan_kembali')->nullable(); // Kondisi barang saat dikembalikan

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
