<?php

namespace App\Filament\Widgets;

use App\Models\Perbaikan;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class PerbaikanChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Tren Perbaikan Per Bulan';
    protected static ?string $description = 'Frekuensi laporan kerusakan sepanjang tahun ini';
    protected static ?int $sort = 3;
    protected static bool $isLazy = false;
    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $user    = Auth::user();
        $isAdmin = $user->role === 'super_admin';
        $year    = now()->year;

        $labels = [];
        $menunggu = [];
        $proses   = [];
        $selesai  = [];

        $bulanNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        for ($m = 1; $m <= 12; $m++) {
            $labels[] = $bulanNames[$m - 1];

            $base = Perbaikan::whereYear('tanggal_rusak', $year)
                ->whereMonth('tanggal_rusak', $m);

            if (!$isAdmin && $user->lokasi_id) {
                $base->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
            }

            $menunggu[] = (clone $base)->where('status_perbaikan', 'menunggu')->count();
            $proses[]   = (clone $base)->where('status_perbaikan', 'proses')->count();
            $selesai[]  = (clone $base)->where('status_perbaikan', 'selesai')->count();
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Menunggu',
                    'data'            => $menunggu,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.15)',
                    'borderColor'     => 'rgb(239, 68, 68)',
                    'borderWidth'     => 2,
                    'tension'         => 0.4,
                    'fill'            => true,
                ],
                [
                    'label'           => 'Sedang Diperbaiki',
                    'data'            => $proses,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.15)',
                    'borderColor'     => 'rgb(245, 158, 11)',
                    'borderWidth'     => 2,
                    'tension'         => 0.4,
                    'fill'            => true,
                ],
                [
                    'label'           => 'Selesai',
                    'data'            => $selesai,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.15)',
                    'borderColor'     => 'rgb(34, 197, 94)',
                    'borderWidth'     => 2,
                    'tension'         => 0.4,
                    'fill'            => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks'       => ['stepSize' => 1],
                ],
            ],
        ];
    }
}
