<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengadaan extends Model
{
    protected $table = 'pengadaans';

    protected $fillable = [
        'user_id', 'lokasi_id',
        'nama_barang', 'spesifikasi', 'jumlah', 'estimasi_harga', 'satuan',
        'alasan', 'link_referensi',
        'status', 'harga_realisasi', 'catatan_admin', 'tanggal_realisasi',
    ];

    protected $casts = [
        'tanggal_realisasi' => 'date',
        'estimasi_harga'    => 'integer',
        'harga_realisasi'   => 'integer',
    ];

    // ─── Relasi ────────────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'menunggu'  => 'warning',
            'disetujui' => 'info',
            'ditolak'   => 'danger',
            'dibeli'    => 'primary',
            'selesai'   => 'success',
            default     => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu'  => 'Menunggu Review',
            'disetujui' => 'Disetujui',
            'ditolak'   => 'Ditolak',
            'dibeli'    => 'Sedang Dibeli',
            'selesai'   => 'Selesai / Diterima',
            default     => $this->status,
        };
    }
}
