<?php

namespace App\Filament\Resources\UnitBarangResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Form;

class RiwayatLokasiRelationManager extends RelationManager
{
    protected static string $relationship = 'riwayatLokasis';
    protected static ?string $title = 'Riwayat Perpindahan Lokasi';

    public function form(Form $form): Form
    {
        // Read-only: tidak ada form (tidak bisa tambah manual dari sini)
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('lokasiAsal.nama_ruangan')
                    ->label('Dari Lab')
                    ->badge()
                    ->color('danger'),

                TextColumn::make('lokasiTujuan.nama_ruangan')
                    ->label('Ke Lab')
                    ->badge()
                    ->color('success'),

                TextColumn::make('user.name')
                    ->label('Dipindahkan Oleh'),

                TextColumn::make('tanggal_pindah')
                    ->label('Tanggal Pindah')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('alasan')
                    ->label('Alasan')
                    ->limit(50)
                    ->placeholder('Tidak ada keterangan'),
            ])
            ->defaultSort('tanggal_pindah', 'desc')
            ->headerActions([])  // Tidak ada tombol tambah manual
            ->actions([]);       // Tidak ada aksi edit/hapus
    }
}
