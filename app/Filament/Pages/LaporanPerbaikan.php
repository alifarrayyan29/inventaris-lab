<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Perbaikan;
use App\Models\UnitBarang;
use App\Exports\PerbaikanExport;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanPerbaikan extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Laporan Maintenance';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int    $navigationSort  = 10;
    protected static ?string $title           = 'Laporan Maintenance & Biaya Perbaikan';

    protected static string $view = 'filament.pages.laporan-perbaikan';

    // Filter tahun yang dipilih user
    public ?int $tahun = null;

    public function mount(): void
    {
        $this->tahun = now()->year;
    }

    /**
     * 10 unit dengan total biaya perbaikan tertinggi pada tahun yang dipilih.
     */
    public function getUnitTermahalProperty()
    {
        return UnitBarang::withSum(
                ['perbaikans as total_biaya' => fn ($q) => $q->whereYear('tanggal_rusak', $this->tahun)],
                'biaya'
            )
            ->withCount(['perbaikans as jumlah_perbaikan' => fn ($q) => $q->whereYear('tanggal_rusak', $this->tahun)])
            ->having('total_biaya', '>', 0)
            ->orderByDesc('total_biaya')
            ->limit(10)
            ->with(['barang', 'lokasi'])
            ->get();
    }

    /**
     * 10 unit yang paling sering rusak pada tahun yang dipilih.
     */
    public function getUnitSeringRusakProperty()
    {
        return UnitBarang::withCount(['perbaikans as jumlah_perbaikan' => fn ($q) => $q->whereYear('tanggal_rusak', $this->tahun)])
            ->withSum(
                ['perbaikans as total_biaya' => fn ($q) => $q->whereYear('tanggal_rusak', $this->tahun)],
                'biaya'
            )
            ->having('jumlah_perbaikan', '>', 0)
            ->orderByDesc('jumlah_perbaikan')
            ->limit(10)
            ->with(['barang', 'lokasi'])
            ->get();
    }

    /**
     * Ringkasan statistik keseluruhan tahun dipilih.
     */
    public function getSummaryProperty(): array
    {
        $perbaikanQuery = Perbaikan::whereYear('tanggal_rusak', $this->tahun);

        $user = Auth::user();
        if ($user->role === 'pengurus' && $user->lokasi_id) {
            $perbaikanQuery->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
        }

        return [
            'total_kejadian' => (clone $perbaikanQuery)->count(),
            'total_biaya'    => (clone $perbaikanQuery)->sum('biaya'),
            'masih_proses'   => (clone $perbaikanQuery)->whereIn('status_perbaikan', ['menunggu', 'proses'])->count(),
            'sudah_selesai'  => (clone $perbaikanQuery)->where('status_perbaikan', 'selesai')->count(),
        ];
    }

    /**
     * Daftar tahun untuk dropdown filter.
     */
    public function getDaftarTahunProperty(): array
    {
        $tahunMin = Perbaikan::min(DB::raw('YEAR(tanggal_rusak)')) ?? now()->year;
        $tahunMax = now()->year;

        $years = [];
        for ($y = $tahunMax; $y >= $tahunMin; $y--) {
            $years[$y] = (string) $y;
        }
        return $years;
    }

    /**
     * Tombol header — Export CSV.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_csv')
                ->label('⬇ Export CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(fn () => (new PerbaikanExport($this->tahun))->downloadCsv()),
        ];
    }
}
