<?php

namespace App\Filament\Resources\RiwayatLokasiResource\Pages;

use App\Filament\Resources\RiwayatLokasiResource;
use Filament\Resources\Pages\ListRecords;

class ListRiwayatLokasis extends ListRecords
{
    protected static string $resource = RiwayatLokasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Tidak ada tombol Create — semua mutasi via Action "Pindahkan" di UnitBarang
        ];
    }
}
