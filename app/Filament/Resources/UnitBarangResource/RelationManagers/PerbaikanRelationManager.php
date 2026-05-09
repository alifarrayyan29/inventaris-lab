<?php

namespace App\Filament\Resources\UnitBarangResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;

class PerbaikanRelationManager extends RelationManager
{
    protected static string $relationship = 'perbaikans';
    protected static ?string $title = 'Riwayat Perbaikan Unit Ini';

    public function form(Form $form): Form
    {
        return $form->schema([
            DatePicker::make('tanggal_rusak')
                ->label('Tanggal Rusak')
                ->required()
                ->default(now()),

            Select::make('status_perbaikan')
                ->options([
                    'menunggu' => 'Menunggu Teknisi',
                    'proses'   => 'Sedang Diperbaiki',
                    'selesai'  => 'Selesai / Normal',
                ])
                ->required()
                ->default('menunggu'),

            DatePicker::make('tanggal_selesai')
                ->label('Tanggal Selesai (isi jika sudah selesai)')
                ->nullable(),

            TextInput::make('biaya')
                ->numeric()
                ->prefix('Rp')
                ->default(0),

            Textarea::make('keluhan')
                ->label('Keluhan / Deskripsi Kerusakan')
                ->required()
                ->columnSpanFull(),

            Textarea::make('keterangan_teknisi')
                ->label('Catatan Teknisi (setelah selesai)')
                ->nullable()
                ->columnSpanFull(),

            Hidden::make('user_id')
                ->default(fn () => Auth::id()),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_rusak')
                    ->label('Tgl Rusak')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('status_perbaikan')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'danger',
                        'proses'   => 'warning',
                        'selesai'  => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'proses'   => 'Proses',
                        'selesai'  => 'Selesai',
                    }),

                TextColumn::make('biaya')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('keluhan')
                    ->limit(40),

                TextColumn::make('tanggal_selesai')
                    ->label('Tgl Selesai')
                    ->date('d M Y')
                    ->placeholder('Belum selesai'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Lapor Kerusakan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('tanggal_rusak', 'desc');
    }
}
