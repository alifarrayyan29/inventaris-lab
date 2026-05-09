<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RiwayatLokasiResource\Pages;
use App\Models\RiwayatLokasi;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RiwayatLokasiResource extends Resource
{
    protected static ?string $model = RiwayatLokasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Riwayat Mutasi';
    protected static ?string $navigationGroup = 'Manajemen Aset';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = 'Riwayat Mutasi Lokasi';
    protected static ?string $pluralModelLabel = 'Riwayat Mutasi Lokasi';

    // Resource ini HANYA untuk baca — tidak ada tambah/edit/hapus manual
    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unitBarang.kode_unit')
                    ->label('Kode Unit')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('unitBarang.barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable(),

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
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('lokasi_tujuan_id')
                    ->label('Lab Tujuan')
                    ->relationship('lokasiTujuan', 'nama_ruangan'),

                SelectFilter::make('lokasi_asal_id')
                    ->label('Lab Asal')
                    ->relationship('lokasiAsal', 'nama_ruangan'),
            ])
            ->actions([
                // Tidak ada edit/delete — ini adalah log permanen
            ])
            ->defaultSort('tanggal_pindah', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRiwayatLokasis::route('/'),
        ];
    }
}
