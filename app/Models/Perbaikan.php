<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perbaikan extends Model
{
    protected $fillable = [
        'unit_barang_id', 'user_id', 'tanggal_rusak', 'tanggal_selesai',
        'biaya', 'status_perbaikan', 'keluhan', 'keterangan_teknisi'
    ];

    protected $casts = [
        'tanggal_rusak'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    /**
     * Unit fisik yang sedang diperbaiki.
     */
    public function unitBarang()
    {
        return $this->belongsTo(UnitBarang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Otomasi Kondisi Unit ──────────────────────────────────────────────────

    protected static function booted()
    {
        // Saat laporan perbaikan baru dibuat → ubah kondisi UNIT menjadi 'perbaikan'
        static::created(function ($perbaikan) {
            $unit = $perbaikan->unitBarang;
            $unit->kondisi = 'perbaikan';
            $unit->save();
        });

        // Saat status diupdate ke 'selesai' → kembalikan kondisi UNIT ke 'normal'
        static::updated(function ($perbaikan) {
            if ($perbaikan->status_perbaikan === 'selesai') {
                $unit = $perbaikan->unitBarang;
                $unit->kondisi = 'normal';
                $unit->save();
            }
        });

        /**
         * Saat laporan dihapus → otomatis reset kondisi unit ke 'normal'.
         * Ini mencegah bug di mana unit terjebak di kondisi 'perbaikan' selamanya
         * karena laporan yang menyebabkannya sudah terhapus.
         */
        static::deleting(function ($perbaikan) {
            $unit = $perbaikan->unitBarang;
            if ($unit) {
                $unit->kondisi = 'normal';
                $unit->save();
            }
        });
    }
}

