<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans'; // Override karena Laravel salah pluralize

    protected $fillable = [
        'unit_barang_id', 'user_id',
        'nama_peminjam', 'identitas_peminjam', 'jenis_peminjam', 'kontak',
        'keperluan', 'tanggal_pinjam', 'batas_kembali', 'tanggal_kembali',
        'status', 'catatan_kembali',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'date',
        'batas_kembali'   => 'date',
        'tanggal_kembali' => 'date',
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function unitBarang()
    {
        return $this->belongsTo(UnitBarang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Otomasi Status Ketersediaan Unit ──────────────────────────────────────

    protected static function booted()
    {
        // Saat peminjaman dibuat → tandai unit sebagai "dipinjam"
        static::created(function ($peminjaman) {
            $peminjaman->unitBarang?->update(['status_ketersediaan' => 'dipinjam']);
        });

        // Saat dikembalikan → kembalikan status unit ke "tersedia"
        static::updated(function ($peminjaman) {
            if ($peminjaman->status === 'dikembalikan') {
                $peminjaman->unitBarang?->update(['status_ketersediaan' => 'tersedia']);
            }
        });

        // Saat record dihapus → pastikan unit kembali tersedia
        static::deleting(function ($peminjaman) {
            if ($peminjaman->status === 'dipinjam') {
                $peminjaman->unitBarang?->update(['status_ketersediaan' => 'tersedia']);
            }
        });
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam'
            && $this->batas_kembali
            && $this->batas_kembali->isPast();
    }
}
