<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $fillable = [
        'barang_id', 'user_id', 'jenis_mutasi', 'jumlah', 'keterangan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Algoritma otomatis memotong/menambah stok
    protected static function booted()
    {
        static::created(function ($riwayat) {
            $barang = $riwayat->barang;
            
            if ($riwayat->jenis_mutasi === 'keluar') {
                $barang->stok -= $riwayat->jumlah;
            } elseif ($riwayat->jenis_mutasi === 'masuk') {
                $barang->stok += $riwayat->jumlah;
            }
            
            $barang->save();
        });
    }
}