<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    // Tambahkan baris ini untuk memberi izin sistem menyimpan data ke kolom nama_ruangan
    protected $fillable = ['nama_ruangan', 'keterangan'];

    public function unitBarangs()
    {
        return $this->hasMany(\App\Models\UnitBarang::class);
    }
}
