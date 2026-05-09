<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\UnitBarang;
use App\Models\Perbaikan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $user    = Auth::user();
        $isAdmin = $user->role === 'super_admin';

        $unitQuery = UnitBarang::query();
        if (!$isAdmin && $user->lokasi_id) {
            $unitQuery->where('lokasi_id', $user->lokasi_id);
        }

        $totalUnit     = (clone $unitQuery)->count();
        $unitNormal    = (clone $unitQuery)->where('kondisi', 'normal')->count();
        $unitRusak     = (clone $unitQuery)->where('kondisi', 'rusak')->count();
        $unitPerbaikan = (clone $unitQuery)->where('kondisi', 'perbaikan')->count();

        $perbaikanQuery = Perbaikan::query();
        if (!$isAdmin && $user->lokasi_id) {
            $perbaikanQuery->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
        }

        $aktif      = (clone $perbaikanQuery)->whereIn('status_perbaikan', ['menunggu', 'proses'])->count();
        $totalBiaya = (clone $perbaikanQuery)->whereYear('tanggal_rusak', now()->year)->sum('biaya') ?? 0;

        $barangCount   = Barang::count();
        $asetCount     = Barang::where('jenis_barang', 'aset')->count();
        $habisCount    = Barang::where('jenis_barang', 'habis_pakai')->count();

        return [
            Stat::make('Total Unit Aset', number_format($totalUnit))
                ->description("{$unitNormal} Normal · {$unitRusak} Rusak · {$unitPerbaikan} Diperbaiki")
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary')
                ->chart([max(1, $totalUnit - 3), max(1, $totalUnit - 1), $totalUnit]),

            Stat::make('Perbaikan Aktif', number_format($aktif))
                ->description($aktif > 0 ? 'Unit sedang menunggu / dalam perbaikan' : 'Semua unit dalam kondisi baik ✓')
                ->descriptionIcon($aktif > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($aktif > 0 ? 'danger' : 'success'),

            Stat::make('Biaya Perbaikan ' . now()->year, 'Rp ' . number_format($totalBiaya, 0, ',', '.'))
                ->description('Total biaya perbaikan tahun ' . now()->year)
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),

            Stat::make('Master Barang', number_format($barangCount))
                ->description("{$asetCount} Aset Tetap · {$habisCount} Habis Pakai")
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('gray'),
        ];
    }
}
