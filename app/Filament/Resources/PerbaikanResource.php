<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PerbaikanResource\Pages;
use App\Models\Perbaikan;
use App\Models\UnitBarang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Support\Facades\Auth;

class PerbaikanResource extends Resource
{
    protected static ?string $model = Perbaikan::class;

    protected static ?string $navigationIcon   = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationLabel  = 'Laporan Perbaikan';
    protected static ?string $navigationGroup  = 'Manajemen Aset';
    protected static ?int    $navigationSort   = 4;
    protected static ?string $modelLabel       = 'Perbaikan';
    protected static ?string $pluralModelLabel = 'Laporan Perbaikan';
    protected static bool    $isGloballySearchable = true;

    /** Badge kuning: jumlah perbaikan aktif (menunggu + proses) */
    public static function getNavigationBadge(): ?string
    {
        $user  = Auth::user();
        $query = Perbaikan::whereIn('status_perbaikan', ['menunggu', 'proses']);
        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
        }
        $count = $query->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Kerusakan')
                    ->schema([
                        Select::make('unit_barang_id')
                            ->label('Unit Barang yang Rusak')
                            ->options(function () {
                                $user = Auth::user();

                                // Hanya unit dengan kondisi 'rusak' yang bisa dibuatkan laporan.
                                // Alur: Pengurus tandai unit sebagai Rusak di Unit Aset,
                                // lalu buat laporan perbaikan di sini.
                                $query = UnitBarang::with(['barang', 'lokasi'])
                                    ->where('kondisi', 'rusak');

                                if ($user->role === 'pengurus' && $user->lokasi_id) {
                                    $query->where('lokasi_id', $user->lokasi_id);
                                }

                                return $query->get()->mapWithKeys(fn ($u) =>
                                    [$u->id => "[{$u->kode_unit}] {$u->barang->nama_barang} — {$u->lokasi->nama_ruangan}"]
                                );
                            })
                            ->searchable()
                            ->required()
                            ->helperText('Hanya unit berkondisi "Rusak" yang muncul di sini.')
                            ->disabledOn('edit')
                            ->dehydrated(),

                        DatePicker::make('tanggal_rusak')
                            ->label('Tanggal Kejadian')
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
                    ])->columns(2),

                Section::make('Detail & Biaya')
                    ->schema([
                        TextInput::make('biaya')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        Textarea::make('keluhan')
                            ->label('Keluhan / Deskripsi Kerusakan')
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('keterangan_teknisi')
                            ->label('Catatan Teknisi (isi setelah selesai diperbaiki)')
                            ->nullable()
                            ->columnSpanFull(),

                        Hidden::make('user_id')
                            ->default(fn () => Auth::id()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('unitBarang.kode_unit')
                    ->label('Kode Unit')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('unitBarang.barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unitBarang.lokasi.nama_ruangan')
                    ->label('Lokasi')
                    ->badge()
                    ->color('info'),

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
                        'menunggu' => 'Menunggu Teknisi',
                        'proses'   => 'Sedang Diperbaiki',
                        'selesai'  => 'Selesai',
                    }),

                TextColumn::make('biaya')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('tanggal_selesai')
                    ->label('Tgl Selesai')
                    ->date('d M Y')
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('status_perbaikan')
                    ->label('Status')
                    ->options([
                        'menunggu' => 'Menunggu Teknisi',
                        'proses'   => 'Sedang Diperbaiki',
                        'selesai'  => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('⚠️ Hapus Laporan Perbaikan?')
                    ->modalDescription(fn ($record): string => match ($record->status_perbaikan) {
                        'menunggu', 'proses' =>
                            'PERINGATAN: Laporan ini masih berstatus AKTIF ('
                            . ($record->status_perbaikan === 'menunggu' ? 'Menunggu Teknisi' : 'Sedang Diperbaiki')
                            . '). Menghapus laporan yang masih aktif TIDAK DIANJURKAN karena ini berarti kamu menghapus catatan kerusakan yang belum ditangani. '
                            . 'Sistem akan otomatis mereset kondisi unit kembali ke "Normal", tapi riwayat kerusakan ini akan hilang selamanya. '
                            . 'Sebaiknya ubah status ke "Selesai" terlebih dahulu sebelum menghapus.',
                        default =>
                            'Laporan ini sudah berstatus Selesai. Menghapusnya akan menghilangkan riwayat perbaikan dan data biaya secara permanen. '
                            . 'Data yang sudah dihapus tidak bisa dikembalikan.',
                    })
                    ->modalSubmitActionLabel('Hapus Permanen')
                    ->modalCancelActionLabel('Batal, Jangan Hapus')
                    ->color('danger'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPerbaikans::route('/'),
            'create' => Pages\CreatePerbaikan::route('/create'),
            'edit'   => Pages\EditPerbaikan::route('/{record}/edit'),
        ];
    }

    /**
     * Pengurus hanya melihat perbaikan unit di lokasinya.
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = Auth::user();

        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->whereHas('unitBarang', fn (Builder $q) =>
                $q->where('lokasi_id', $user->lokasi_id)
            );
        }

        return $query;
    }
}

