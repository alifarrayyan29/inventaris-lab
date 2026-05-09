<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangResource\Pages;
use App\Filament\Resources\BarangResource\RelationManagers;
use App\Models\Barang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';
    protected static ?string $navigationLabel = 'Master Barang';
    protected static ?string $navigationGroup = 'Manajemen Aset';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Barang';
    protected static ?string $pluralModelLabel = 'Master Barang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Utama')
                    ->schema([
                        TextInput::make('kode_barang')
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('nama_barang')
                            ->required(),
                        Select::make('kategori_id')
                            ->relationship('kategori', 'nama_kategori')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('lokasi_id')
                            ->relationship('lokasi', 'nama_ruangan')
                            ->searchable()
                            ->preload()
                            ->required()
                            // Default otomatis terisi ruangan milik user yang sedang login
                            ->default(fn () => Auth::user()->lokasi_id)
                            // Kunci pilihan dropdown jika yang login adalah pengurus
                            ->disabled(fn () => Auth::user()->role === 'pengurus')
                            // Wajib ditambahkan agar data yang dikunci (disabled) tetap dikirim ke database saat disave
                            ->dehydrated(),
                    ])->columns(2),

                Section::make('Jenis & Stok')
                    ->schema([
                        Select::make('jenis_barang')
                            ->options([
                                'aset'        => '🏷️ Aset Tetap (per unit)',
                                'habis_pakai' => '📦 Barang Habis Pakai (stok)',
                            ])
                            ->required()
                            ->default('aset')
                            ->helperText('Aset Tetap → kondisi dikelola per unit di menu "Unit Aset". Habis Pakai → stok dikelola lewat Riwayat Stok.'),

                        TextInput::make('stok')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->helperText('Untuk Habis Pakai: stok aktual. Untuk Aset Tetap: total unit terdaftar (otomatis).'),

                        TextInput::make('satuan')
                            ->placeholder('Contoh: Unit, Rim, Pcs')
                            ->default('unit')
                            ->required(),
                    ])->columns(3),

                Section::make('Keterangan Tambahan')
                    ->schema([
                        Textarea::make('deskripsi')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_barang')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('nama_barang')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('kategori.nama_kategori')
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('lokasi.nama_ruangan')
                    ->sortable()
                    ->badge()
                    ->color('info'),
                TextColumn::make('jenis_barang')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aset'        => 'success',
                        'habis_pakai' => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'aset'        => 'Aset Tetap',
                        'habis_pakai' => 'Habis Pakai',
                    }),
                TextColumn::make('stok')
                    ->numeric()
                    ->sortable()
                    ->suffix(fn ($record) => ' ' . $record->satuan),

                TextColumn::make('unit_barangs_count')
                    ->label('Jml Unit')
                    ->counts('unitBarangs')
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->tooltip('Jumlah unit fisik yang terdaftar (untuk Aset Tetap)'),
            ])
            ->filters([
                SelectFilter::make('jenis_barang')
                    ->label('Jenis')
                    ->options([
                        'aset'        => 'Aset Tetap',
                        'habis_pakai' => 'Habis Pakai',
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\UnitBarangRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBarangs::route('/'),
            'create' => Pages\CreateBarang::route('/create'),
            'edit'   => Pages\EditBarang::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = Auth::user();

        // Jika yang login adalah pengurus, hanya tampilkan barang di lokasi miliknya
        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->where('lokasi_id', $user->lokasi_id);
        }

        // Jika super_admin, fungsi ini akan mengembalikan semua data tanpa difilter
        return $query;
    }
}
