<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UnitBarangResource\Pages;
use App\Filament\Resources\UnitBarangResource\RelationManagers;
use App\Models\UnitBarang;
use App\Models\Lokasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class UnitBarangResource extends Resource
{
    protected static ?string $model = UnitBarang::class;

    protected static ?string $navigationIcon   = 'heroicon-o-cpu-chip';
    protected static ?string $navigationLabel  = 'Unit Aset';
    protected static ?string $navigationGroup  = 'Manajemen Aset';
    protected static ?int    $navigationSort   = 2;
    protected static ?string $modelLabel       = 'Unit Aset';
    protected static ?string $pluralModelLabel = 'Unit Aset';
    protected static bool    $isGloballySearchable = true;

    /** Badge merah: jumlah unit rusak + perbaikan */
    public static function getNavigationBadge(): ?string
    {
        $user  = Auth::user();
        $query = UnitBarang::whereIn('kondisi', ['rusak', 'perbaikan']);
        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->where('lokasi_id', $user->lokasi_id);
        }
        $count = $query->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identitas Unit')
                    ->schema([
                        Select::make('barang_id')
                            ->label('Barang (Template)')
                            ->options(\App\Models\Barang::where('jenis_barang', 'aset')->pluck('nama_barang', 'id'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('kode_unit')
                            ->label('Kode Unit')
                            ->placeholder('Contoh: AC-LAB1-001')
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('nomor_seri')
                            ->label('Nomor Seri (dari vendor)')
                            ->placeholder('Opsional')
                            ->nullable(),

                        Select::make('lokasi_id')
                            ->label('Lokasi Saat Ini')
                            ->relationship('lokasi', 'nama_ruangan')
                            ->searchable()
                            ->preload()
                            ->required()
                            // Default ke lab pengurus yang login
                            ->default(fn () => Auth::user()->lokasi_id)
                            // Pengurus tidak bisa ubah lokasi (hanya super_admin)
                            ->disabled(fn () => Auth::user()->role === 'pengurus')
                            ->dehydrated(),
                    ])->columns(2),

                Section::make('Kondisi & Pengadaan')
                    ->schema([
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
                            ->label('Keterangan Tambahan')
                            ->columnSpanFull()
                            ->nullable(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kode_unit')
                    ->label('Kode Unit')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),

                TextColumn::make('barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('lokasi.nama_ruangan')
                    ->label('Lokasi')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('kondisi')
                    ->label('Kondisi')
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

                TextColumn::make('perbaikans_count')
                    ->label('Total Perbaikan')
                    ->counts('perbaikans')
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state === 0 => 'success',
                        $state <= 2  => 'warning',
                        default      => 'danger',
                    }),

                TextColumn::make('tanggal_pengadaan')
                    ->label('Tgl Pengadaan')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('kondisi')
                    ->options([
                        'normal'    => 'Normal',
                        'rusak'     => 'Rusak',
                        'perbaikan' => 'Sedang Diperbaiki',
                    ]),

                SelectFilter::make('lokasi_id')
                    ->label('Lokasi')
                    ->relationship('lokasi', 'nama_ruangan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                // Action Pindahkan Unit — hanya super_admin
                Action::make('pindahkan')
                    ->label('Pindahkan')
                    ->icon('heroicon-o-arrow-right-circle')
                    ->color('warning')
                    ->visible(fn () => Auth::user()->role === 'super_admin')
                    ->form([
                        Select::make('lokasi_tujuan_id')
                            ->label('Pindahkan ke Lab / Ruangan')
                            ->options(Lokasi::all()->pluck('nama_ruangan', 'id'))
                            ->required(),

                        DatePicker::make('tanggal_pindah')
                            ->label('Tanggal Pemindahan')
                            ->required()
                            ->default(now()),

                        Textarea::make('alasan')
                            ->label('Alasan Pemindahan')
                            ->placeholder('Contoh: Permintaan kepala lab, rotasi aset, dll.')
                            ->nullable(),
                    ])
                    ->action(function (UnitBarang $record, array $data) {
                        // Catat ke riwayat_lokasi
                        $record->riwayatLokasis()->create([
                            'lokasi_asal_id'    => $record->lokasi_id,
                            'lokasi_tujuan_id'  => $data['lokasi_tujuan_id'],
                            'user_id'           => Auth::id(),
                            'tanggal_pindah'    => $data['tanggal_pindah'],
                            'alasan'            => $data['alasan'] ?? null,
                        ]);
                        // lokasi_id unit akan diupdate otomatis lewat RiwayatLokasi::booted()

                        Notification::make()
                            ->title('Unit berhasil dipindahkan!')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PerbaikanRelationManager::class,
            RelationManagers\RiwayatLokasiRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListUnitBarangs::route('/'),
            'create' => Pages\CreateUnitBarang::route('/create'),
            'edit'   => Pages\EditUnitBarang::route('/{record}/edit'),
        ];
    }

    /**
     * Pengurus hanya melihat unit di lokasi mereka sendiri.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = Auth::user();

        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->where('lokasi_id', $user->lokasi_id);
        }

        return $query;
    }
}
