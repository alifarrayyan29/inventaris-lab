<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatLokasi extends Model
{
    protected $fillable = [
        'unit_barang_id', 'lokasi_asal_id', 'lokasi_tujuan_id',
        'user_id', 'tanggal_pindah', 'alasan'
    ];

    protected $casts = [
        'tanggal_pindah' => 'date',
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function unitBarang()
    {
        return $this->belongsTo(UnitBarang::class);
    }

    public function lokasiAsal()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_asal_id');
    }

    public function lokasiTujuan()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Otomasi ───────────────────────────────────────────────────────────────

    protected static function booted()
    {
        /**
         * Setiap kali record riwayat_lokasi dibuat,
         * otomatis update lokasi_id pada unit_barang ke lokasi tujuan.
         */
        static::created(function ($riwayat) {
            $unit = $riwayat->unitBarang;
            $unit->lokasi_id = $riwayat->lokasi_tujuan_id;
            $unit->save();
        });
    }
}
