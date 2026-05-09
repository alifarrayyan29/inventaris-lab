<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RiwayatStokResource\Pages;
use App\Filament\Resources\RiwayatStokResource\RelationManagers;
use App\Models\RiwayatStok;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;

class RiwayatStokResource extends Resource
{
    protected static ?string $model = RiwayatStok::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('barang_id')
                    ->relationship('barang', 'nama_barang', function (Builder $query) {
                        // Filter: Hanya tampilkan barang yang jenisnya "habis_pakai"
                        // Dan jika yang login adalah pengurus, hanya tampilkan barang di labnya
                        $user = Auth::user();
                        $query->where('jenis_barang', 'habis_pakai');
                        
                        if ($user->role === 'pengurus') {
                            $query->where('lokasi_id', $user->lokasi_id);
                        }
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                    
                Select::make('jenis_mutasi')
                    ->options([
                        'keluar' => 'Barang Keluar (Dipakai)',
                        'masuk' => 'Barang Masuk (Tambah Stok)',
                    ])
                    ->required(),
                    
                TextInput::make('jumlah')
                    ->numeric()
                    ->required()
                    ->minValue(1),
                    
                Textarea::make('keterangan')
                    ->required(),
                    
                // Simpan ID user yang sedang login secara sembunyi-sembunyi
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Dicatat Oleh')
                    ->sortable(),
                TextColumn::make('jenis_mutasi')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'masuk' => 'success',
                        'keluar' => 'danger',
                    }),
                TextColumn::make('jumlah')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->limit(50),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc'); // Urutkan dari yang terbaru
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRiwayatStoks::route('/'),
            'create' => Pages\CreateRiwayatStok::route('/create'),
            'edit' => Pages\EditRiwayatStok::route('/{record}/edit'),
        ];
    }
}
