<?php

namespace App\Filament\Resources\PengadaanResource\Pages;

use App\Filament\Resources\PengadaanResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListPengadaans extends ListRecords
{
    protected static string $resource = PengadaanResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()->label('Ajukan Pengadaan Baru')];
    }
}
