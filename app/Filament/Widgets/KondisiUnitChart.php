<?php

namespace App\Filament\Widgets;

use App\Models\UnitBarang;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class KondisiUnitChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Kondisi Aset';
    protected static ?string $description = 'Status kondisi seluruh unit aset terdaftar';
    protected static ?int $sort = 4;
    protected static bool $isLazy = false;

    protected function getData(): array
    {
        $user    = Auth::user();
        $isAdmin = $user->role === 'super_admin';

        $query = UnitBarang::query();
        if (!$isAdmin && $user->lokasi_id) {
            $query->where('lokasi_id', $user->lokasi_id);
        }

        $normal    = (clone $query)->where('kondisi', 'normal')->count();
        $rusak     = (clone $query)->where('kondisi', 'rusak')->count();
        $perbaikan = (clone $query)->where('kondisi', 'perbaikan')->count();

        return [
            'datasets' => [
                [
                    'data'            => [$normal, $rusak, $perbaikan],
                    'backgroundColor' => [
                        'rgba(34, 197, 94, 0.85)',
                        'rgba(239, 68, 68, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                    ],
                    'borderColor' => ['#15803d', '#b91c1c', '#b45309'],
                    'borderWidth' => 2,
                    'hoverOffset' => 8,
                ],
            ],
            'labels' => [
                "Normal ({$normal})",
                "Rusak ({$rusak})",
                "Diperbaiki ({$perbaikan})",
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'cutout' => '65%',
        ];
    }
}
