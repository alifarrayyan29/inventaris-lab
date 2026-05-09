<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitBarang extends Model
{
    protected $fillable = [
        'barang_id', 'lokasi_id', 'kode_unit', 'nomor_seri',
        'kondisi', 'status_ketersediaan', 'tanggal_pengadaan', 'keterangan'
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function perbaikans()
    {
        return $this->hasMany(Perbaikan::class);
    }

    public function riwayatLokasis()
    {
        return $this->hasMany(RiwayatLokasi::class);
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function peminjamanAktif()
    {
        return $this->hasOne(Peminjaman::class)->where('status', 'dipinjam')->latest();
    }

    // ─── Helper Methods ────────────────────────────────────────────────────────

    /**
     * Hitung total biaya semua perbaikan unit ini sepanjang masa pakainya.
     */
    public function totalBiayaPerbaikan(): int
    {
        return $this->perbaikans()->sum('biaya') ?? 0;
    }

    /**
     * Hitung berapa kali unit ini pernah rusak (sudah selesai diperbaiki).
     */
    public function jumlahPerbaikan(): int
    {
        return $this->perbaikans()->count();
    }
}
