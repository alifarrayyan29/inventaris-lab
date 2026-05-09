<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LokasiResource\Pages;
use App\Models\Lokasi;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;

class LokasiResource extends Resource
{
    protected static ?string $model = Lokasi::class;

    protected static ?string $navigationIcon  = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'Lokasi / Lab';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int    $navigationSort  = 15;
    protected static ?string $modelLabel      = 'Lokasi';
    protected static ?string $pluralModelLabel = 'Lokasi / Lab';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Lokasi')
                    ->schema([
                        TextInput::make('nama_ruangan')
                            ->label('Nama Ruangan / Lab')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Lab TIK 1, Lab Multimedia'),

                        Textarea::make('keterangan')
                            ->label('Keterangan / Deskripsi')
                            ->nullable()
                            ->placeholder('Contoh: Lantai 1 Gedung A, kapasitas 40 komputer')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_ruangan')
                    ->label('Nama Ruangan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(60)
                    ->placeholder('—'),

                TextColumn::make('unit_barangs_count')
                    ->label('Jml Unit Aset')
                    ->counts('unitBarangs')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListLokasis::route('/'),
            'create' => Pages\CreateLokasi::route('/create'),
            'edit'   => Pages\EditLokasi::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->role === 'super_admin';
    }
}
