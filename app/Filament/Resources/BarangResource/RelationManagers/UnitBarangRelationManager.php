<?php

namespace App\Filament\Resources\BarangResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class UnitBarangRelationManager extends RelationManager
{
    protected static string $relationship = 'unitBarangs';
    protected static ?string $title = 'Unit Fisik Terdaftar';

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('kode_unit')
                ->label('Kode Unit')
                ->placeholder('Contoh: AC-LAB1-001')
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('nomor_seri')
                ->label('Nomor Seri')
                ->nullable(),

            Select::make('lokasi_id')
                ->label('Lokasi')
                ->relationship('lokasi', 'nama_ruangan')
                ->required()
                ->default(fn () => Auth::user()->lokasi_id)
                ->disabled(fn () => Auth::user()->role === 'pengurus')
                ->dehydrated(),

            Select::make('kondisi')
                ->options([
                    'normal'    => 'Normal / Baik',
                    'rusak'     => 'Rusak',
                    'perbaikan' => 'Sedang Diperbaiki',
                ])
                ->required()
                ->default('normal')
                ->helperText('Tandai "Rusak" agar bisa dibuat Laporan Perbaikan.'),

            DatePicker::make('tanggal_pengadaan')
                ->label('Tanggal Pengadaan')
                ->nullable(),

            Textarea::make('keterangan')
                ->label('Keterangan')
                ->nullable()
                ->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_unit')
                    ->label('Kode Unit')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('lokasi.nama_ruangan')
                    ->label('Lokasi Saat Ini')
                    ->badge()
                    ->color('info'),

                TextColumn::make('kondisi')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'normal'    => 'success',
                        'rusak'     => 'danger',
                        'perbaikan' => 'warning',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'normal'    => 'Normal',
                        'rusak'     => 'Rusak',
                        'perbaikan' => 'Sedang Diperbaiki',
                        default     => $state,
                    }),

                TextColumn::make('nomor_seri')
                    ->label('No. Seri')
                    ->placeholder('—'),

                TextColumn::make('tanggal_pengadaan')
                    ->label('Tgl Pengadaan')
                    ->date('d M Y')
                    ->placeholder('—'),

                TextColumn::make('perbaikans_count')
                    ->label('Perbaikan')
                    ->counts('perbaikans')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'success',
                        $state <= 2  => 'warning',
                        default      => 'danger',
                    }),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah Unit Baru'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('kode_unit');
    }
}
