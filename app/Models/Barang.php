<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang', 'nama_barang', 'kategori_id', 'lokasi_id',
        'jenis_barang', 'kondisi', 'stok', 'satuan', 'deskripsi'
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    /**
     * Unit-unit fisik dari barang ini (hanya untuk jenis_barang = 'aset').
     */
    public function unitBarangs()
    {
        return $this->hasMany(UnitBarang::class);
    }

    /**
     * Riwayat mutasi stok (hanya untuk jenis_barang = 'habis_pakai').
     */
    public function riwayatStoks()
    {
        return $this->hasMany(RiwayatStok::class);
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    /**
     * Hitung jumlah unit yang kondisinya masih bisa dipakai (bukan rusak_berat).
     */
    public function jumlahUnitAktif(): int
    {
        return $this->unitBarangs()->whereIn('kondisi', ['normal', 'rusak_ringan', 'perbaikan'])->count();
    }
}

