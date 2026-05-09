<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengadaanResource\Pages;
use App\Models\Pengadaan;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PengadaanResource extends Resource
{
    protected static ?string $model = Pengadaan::class;

    protected static ?string $navigationIcon  = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Pengajuan Pengadaan';
    protected static ?string $navigationGroup = 'Pengadaan';
    protected static ?int    $navigationSort  = 5;
    protected static ?string $modelLabel      = 'Pengajuan';
    protected static ?string $pluralModelLabel = 'Pengajuan Pengadaan';

    /** Badge kuning: jumlah pengajuan yang masih menunggu review */
    public static function getNavigationBadge(): ?string
    {
        $count = Pengadaan::where('status', 'menunggu')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        $isAdmin = Auth::user()->role === 'super_admin';

        return $form->schema([

            // ── KOLOM KIRI ─────────────────────────────────────────────
            Section::make('Detail Barang yang Diajukan')
                ->description('Isi informasi barang yang dibutuhkan secara lengkap agar mudah ditinjau.')
                ->icon('heroicon-o-archive-box')
                ->schema([
                    TextInput::make('nama_barang')
                        ->label('Nama Barang')
                        ->required()
                        ->placeholder('Contoh: PC Desktop Core i5 Gen 12')
                        ->maxLength(255),

                    Select::make('lokasi_id')
                        ->label('Untuk Laboratorium')
                        ->relationship('lokasi', 'nama_ruangan')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->default(fn () => Auth::user()->lokasi_id)
                        ->disabled(fn () => Auth::user()->role === 'pengurus')
                        ->dehydrated(),

                    TextInput::make('jumlah')
                        ->label('Jumlah')
                        ->numeric()
                        ->default(1)
                        ->minValue(1)
                        ->required(),

                    TextInput::make('satuan')
                        ->label('Satuan')
                        ->default('Unit')
                        ->required(),

                    TextInput::make('estimasi_harga')
                        ->label('Estimasi Harga Total (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0)
                        ->required(),

                    TextInput::make('link_referensi')
                        ->label('Link Referensi Produk')
                        ->url()
                        ->placeholder('https://tokopedia.com/...')
                        ->nullable()
                        ->columnSpanFull(),

                    Textarea::make('spesifikasi')
                        ->label('Spesifikasi Lengkap')
                        ->placeholder('RAM 8GB, SSD 256GB, Windows 11...')
                        ->nullable()
                        ->rows(3)
                        ->columnSpanFull(),

                    Textarea::make('alasan')
                        ->label('Alasan & Urgensi Pengajuan')
                        ->placeholder('Jelaskan mengapa barang ini dibutuhkan...')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

            // ── REVIEW ADMIN (hanya super_admin) ───────────────────────
            Section::make('Review Admin')
                ->description('Bagian ini hanya diisi oleh Super Admin.')
                ->icon('heroicon-o-clipboard-document-check')
                ->schema([
                    Select::make('status')
                        ->options([
                            'menunggu'  => '⏳ Menunggu Review',
                            'disetujui' => '✅ Disetujui',
                            'ditolak'   => '❌ Ditolak',
                            'dibeli'    => '🛒 Sedang Dibeli',
                            'selesai'   => '📦 Selesai / Diterima',
                        ])
                        ->default('menunggu')
                        ->required()
                        ->live(),

                    TextInput::make('harga_realisasi')
                        ->label('Harga Realisasi Pembelian (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->nullable()
                        ->visible(fn (Forms\Get $get) => in_array($get('status'), ['dibeli', 'selesai'])),

                    DatePicker::make('tanggal_realisasi')
                        ->label('Tanggal Realisasi / Barang Diterima')
                        ->nullable()
                        ->visible(fn (Forms\Get $get) => $get('status') === 'selesai'),

                    Textarea::make('catatan_admin')
                        ->label('Catatan Admin')
                        ->placeholder('Alasan penolakan atau catatan tambahan...')
                        ->nullable()
                        ->columnSpanFull(),
                ])->columns(2)
                  ->visible($isAdmin),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tgl Pengajuan')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record) => "Jml: {$record->jumlah} {$record->satuan}"),

                TextColumn::make('lokasi.nama_ruangan')
                    ->label('Lab')
                    ->badge()
                    ->color('info'),

                TextColumn::make('estimasi_harga')
                    ->label('Estimasi Harga')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Pengaju')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu'  => 'warning',
                        'disetujui' => 'info',
                        'ditolak'   => 'danger',
                        'dibeli'    => 'primary',
                        'selesai'   => 'success',
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'menunggu'  => '⏳ Menunggu Review',
                        'disetujui' => '✅ Disetujui',
                        'ditolak'   => '❌ Ditolak',
                        'dibeli'    => '🛒 Sedang Dibeli',
                        'selesai'   => '📦 Selesai',
                        default     => $state,
                    }),

                TextColumn::make('harga_realisasi')
                    ->label('Harga Realisasi')
                    ->money('IDR')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'menunggu'  => 'Menunggu Review',
                        'disetujui' => 'Disetujui',
                        'ditolak'   => 'Ditolak',
                        'dibeli'    => 'Sedang Dibeli',
                        'selesai'   => 'Selesai',
                    ]),
                SelectFilter::make('lokasi_id')
                    ->label('Laboratorium')
                    ->relationship('lokasi', 'nama_ruangan'),
            ])
            ->actions([
                // Aksi cepat: Setujui — hanya admin
                Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Pengajuan Ini?')
                    ->modalDescription(fn ($record) => "Anda akan menyetujui pengajuan \"{$record->nama_barang}\" dari {$record->user?->name}.")
                    ->visible(fn ($record) => Auth::user()->role === 'super_admin' && $record->status === 'menunggu')
                    ->action(function ($record) {
                        $record->update(['status' => 'disetujui']);
                        Notification::make()->title('Pengajuan disetujui!')->success()->send();
                    }),

                // Aksi cepat: Tolak — hanya admin
                Action::make('tolak')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Textarea::make('catatan_admin')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->placeholder('Jelaskan alasan penolakan...')
                            ->rows(3),
                    ])
                    ->visible(fn ($record) => Auth::user()->role === 'super_admin' && $record->status === 'menunggu')
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status'        => 'ditolak',
                            'catatan_admin' => $data['catatan_admin'],
                        ]);
                        Notification::make()->title('Pengajuan ditolak.')->danger()->send();
                    }),

                // Edit lengkap
                Tables\Actions\EditAction::make()->label('Detail'),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn ($record) => $record->status === 'menunggu'),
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
            'index'  => Pages\ListPengadaans::route('/'),
            'create' => Pages\CreatePengadaan::route('/create'),
            'edit'   => Pages\EditPengadaan::route('/{record}/edit'),
        ];
    }

    /** Pengurus hanya melihat pengajuan miliknya sendiri */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user  = Auth::user();

        if ($user->role === 'pengurus') {
            $query->where('user_id', $user->id);
        }

        return $query;
    }
}
