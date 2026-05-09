<?php

namespace App\Filament\Widgets;

use App\Models\Perbaikan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RecentPerbaikan extends BaseWidget
{
    protected static ?int $sort = 2;
    protected static bool $isLazy = false;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $user    = Auth::user();
        $isAdmin = $user->role === 'super_admin';

        return $table
            ->heading('Laporan Perbaikan Terbaru')
            ->description('10 laporan perbaikan terakhir yang masuk')
            ->query(function () use ($user, $isAdmin): Builder {
                $q = Perbaikan::with(['unitBarang.barang', 'unitBarang.lokasi'])
                    ->latest('tanggal_rusak');

                if (!$isAdmin && $user->lokasi_id) {
                    $q->whereHas('unitBarang', fn ($sq) => $sq->where('lokasi_id', $user->lokasi_id));
                }

                return $q; // Kembalikan Eloquent Builder langsung
            })
            ->columns([
                Tables\Columns\TextColumn::make('unitBarang.kode_unit')
                    ->label('Kode Unit')
                    ->weight('bold')
                    ->searchable()
                    ->fontFamily('mono'),

                Tables\Columns\TextColumn::make('unitBarang.barang.nama_barang')
                    ->label('Nama Barang')
                    ->searchable(),

                Tables\Columns\TextColumn::make('unitBarang.lokasi.nama_ruangan')
                    ->label('Lokasi')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('keluhan')
                    ->label('Keluhan')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->keluhan),

                Tables\Columns\TextColumn::make('status_perbaikan')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'danger',
                        'proses'   => 'warning',
                        'selesai'  => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'proses'   => 'Diperbaiki',
                        'selesai'  => 'Selesai',
                    }),

                Tables\Columns\TextColumn::make('tanggal_rusak')
                    ->label('Tgl Rusak')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('biaya')
                    ->label('Biaya')
                    ->money('IDR')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label('Detail')
                    ->icon('heroicon-m-eye')
                    ->url(fn ($record) => route('filament.admin.resources.perbaikans.edit', $record))
                    ->openUrlInNewTab(),
            ])
            ->defaultPaginationPageOption(10)
            ->paginated([10, 25]);
    }
}
