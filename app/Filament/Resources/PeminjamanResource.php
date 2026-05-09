<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PeminjamanResource\Pages;
use App\Models\Peminjaman;
use App\Models\UnitBarang;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;

    protected static ?string $navigationIcon  = 'heroicon-o-arrow-right-on-rectangle';
    protected static ?string $navigationLabel = 'Peminjaman Aset';
    protected static ?string $navigationGroup = 'Pengadaan';
    protected static ?int    $navigationSort  = 6;
    protected static ?string $modelLabel      = 'Peminjaman';
    protected static ?string $pluralModelLabel = 'Peminjaman Aset';

    /** Badge merah: jumlah aset yang sedang dipinjam */
    public static function getNavigationBadge(): ?string
    {
        $user  = Auth::user();
        $query = Peminjaman::where('status', 'dipinjam');

        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
        }

        $count = $query->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Section::make('Informasi Peminjam')
                ->description('Data orang yang meminjam aset.')
                ->icon('heroicon-o-user')
                ->schema([
                    TextInput::make('nama_peminjam')
                        ->label('Nama Lengkap Peminjam')
                        ->required()
                        ->placeholder('Contoh: Dr. Budi Santoso, S.Kom'),

                    TextInput::make('identitas_peminjam')
                        ->label('NIM / NIP / Identitas')
                        ->required()
                        ->placeholder('Contoh: 2021001234'),

                    Select::make('jenis_peminjam')
                        ->label('Jenis Peminjam')
                        ->options([
                            'mahasiswa' => '🎓 Mahasiswa',
                            'dosen'     => '👨‍🏫 Dosen',
                            'staff'     => '🧑‍💼 Staff',
                            'lainnya'   => '👤 Lainnya',
                        ])
                        ->required()
                        ->default('mahasiswa'),

                    TextInput::make('kontak')
                        ->label('No. HP / WhatsApp')
                        ->tel()
                        ->nullable()
                        ->placeholder('Contoh: 081234567890'),
                ])->columns(2),

            Section::make('Detail Peminjaman')
                ->description('Unit aset yang dipinjam dan waktu peminjaman.')
                ->icon('heroicon-o-cube')
                ->schema([
                    Select::make('unit_barang_id')
                        ->label('Unit Barang yang Dipinjam')
                        ->options(function () {
                            $user = Auth::user();

                            // Hanya tampilkan unit: kondisi NORMAL & status TERSEDIA
                            $query = UnitBarang::with(['barang', 'lokasi'])
                                ->where('kondisi', 'normal')
                                ->where('status_ketersediaan', 'tersedia');

                            if ($user->role === 'pengurus' && $user->lokasi_id) {
                                $query->where('lokasi_id', $user->lokasi_id);
                            }

                            return $query->get()->mapWithKeys(fn ($u) =>
                                [$u->id => "[{$u->kode_unit}] {$u->barang?->nama_barang} — {$u->lokasi?->nama_ruangan}"]
                            );
                        })
                        ->searchable()
                        ->required()
                        ->helperText('Hanya menampilkan unit yang kondisinya Normal dan belum dipinjam.')
                        ->disabledOn('edit')
                        ->dehydrated()
                        ->columnSpanFull(),

                    Textarea::make('keperluan')
                        ->label('Keperluan / Tujuan Peminjaman')
                        ->placeholder('Contoh: Kegiatan UAS Pemrograman, tanggal 15 Mei 2026')
                        ->nullable()
                        ->columnSpanFull(),

                    DatePicker::make('tanggal_pinjam')
                        ->label('Tanggal Pinjam')
                        ->required()
                        ->default(now()),

                    DatePicker::make('batas_kembali')
                        ->label('Batas Waktu Kembali')
                        ->required()
                        ->minDate(now()),
                ])->columns(2),

            Section::make('Status Pengembalian')
                ->description('Diisi saat barang dikembalikan.')
                ->icon('heroicon-o-arrow-left-on-rectangle')
                ->schema([
                    Select::make('status')
                        ->options([
                            'dipinjam'     => '📤 Sedang Dipinjam',
                            'dikembalikan' => '✅ Sudah Dikembalikan',
                            'terlambat'    => '⚠️ Terlambat',
                        ])
                        ->default('dipinjam')
                        ->required()
                        ->live(),

                    DatePicker::make('tanggal_kembali')
                        ->label('Tanggal Kembali Aktual')
                        ->nullable()
                        ->visible(fn (Forms\Get $get) => $get('status') === 'dikembalikan'),

                    Textarea::make('catatan_kembali')
                        ->label('Catatan Kondisi Saat Kembali')
                        ->placeholder('Contoh: Barang kembali dalam kondisi baik.')
                        ->nullable()
                        ->columnSpanFull()
                        ->visible(fn (Forms\Get $get) => $get('status') === 'dikembalikan'),
                ])->columns(2)
                  ->hiddenOn('create'),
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
                    ->weight('bold')
                    ->fontFamily('mono')
                    ->description(fn ($record) => $record->unitBarang?->barang?->nama_barang),

                TextColumn::make('unitBarang.lokasi.nama_ruangan')
                    ->label('Lab')
                    ->badge()
                    ->color('info'),

                TextColumn::make('nama_peminjam')
                    ->label('Peminjam')
                    ->searchable()
                    ->description(fn ($record) => match ($record->jenis_peminjam) {
                        'mahasiswa' => "🎓 {$record->identitas_peminjam}",
                        'dosen'     => "👨‍🏫 {$record->identitas_peminjam}",
                        'staff'     => "🧑‍💼 {$record->identitas_peminjam}",
                        default     => $record->identitas_peminjam,
                    }),

                TextColumn::make('tanggal_pinjam')
                    ->label('Tgl Pinjam')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('batas_kembali')
                    ->label('Batas Kembali')
                    ->date('d M Y')
                    ->sortable()
                    ->color(fn ($record): string =>
                        $record->status === 'dipinjam' && $record->batas_kembali?->isPast()
                            ? 'danger' : 'gray'
                    ),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dipinjam'     => 'primary',
                        'dikembalikan' => 'success',
                        'terlambat'    => 'danger',
                        default        => 'gray',
                    })
                    ->formatStateUsing(fn ($record, string $state): string =>
                        match (true) {
                            $state === 'dipinjam' && $record->batas_kembali?->isPast() => '⚠️ Terlambat!',
                            $state === 'dipinjam'     => '📤 Dipinjam',
                            $state === 'dikembalikan' => '✅ Dikembalikan',
                            $state === 'terlambat'    => '⚠️ Terlambat',
                            default => $state,
                        }
                    ),

                TextColumn::make('tanggal_kembali')
                    ->label('Tgl Kembali')
                    ->date('d M Y')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'dipinjam'     => 'Sedang Dipinjam',
                        'dikembalikan' => 'Sudah Dikembalikan',
                        'terlambat'    => 'Terlambat',
                    ]),
                SelectFilter::make('jenis_peminjam')
                    ->label('Jenis Peminjam')
                    ->options([
                        'mahasiswa' => 'Mahasiswa',
                        'dosen'     => 'Dosen',
                        'staff'     => 'Staff',
                        'lainnya'   => 'Lainnya',
                    ]),
            ])
            ->actions([
                // Aksi cepat: Kembalikan Barang — tanpa perlu buka halaman edit
                Action::make('kembalikan')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'dipinjam')
                    ->form([
                        DatePicker::make('tanggal_kembali')
                            ->label('Tanggal Kembali Aktual')
                            ->required()
                            ->default(now()),

                        Textarea::make('catatan_kembali')
                            ->label('Catatan Kondisi Barang Saat Kembali')
                            ->placeholder('Contoh: Barang dikembalikan dalam kondisi baik.')
                            ->nullable()
                            ->rows(2),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status'          => 'dikembalikan',
                            'tanggal_kembali' => $data['tanggal_kembali'],
                            'catatan_kembali' => $data['catatan_kembali'] ?? null,
                        ]);

                        Notification::make()
                            ->title("✅ Barang {$record->unitBarang?->kode_unit} berhasil dikembalikan!")
                            ->success()
                            ->send();
                    }),

                Tables\Actions\EditAction::make()->label('Detail'),

                Tables\Actions\DeleteAction::make()
                    ->before(function ($record) {
                        // Jika dihapus, pastikan unit kembali tersedia
                        if ($record->status === 'dipinjam') {
                            $record->unitBarang?->update(['status_ketersediaan' => 'tersedia']);
                        }
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPeminjamans::route('/'),
            'create' => Pages\CreatePeminjaman::route('/create'),
            'edit'   => Pages\EditPeminjaman::route('/{record}/edit'),
        ];
    }

    /** Pengurus hanya melihat peminjaman aset di labnya */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = Auth::user();

        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $query->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
        }

        return $query;
    }
}
