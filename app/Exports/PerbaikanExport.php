<?php

namespace App\Exports;

use App\Models\Perbaikan;
use Illuminate\Support\Facades\Auth;

class PerbaikanExport
{
    protected int $tahun;

    public function __construct(int $tahun)
    {
        $this->tahun = $tahun;
    }

    /**
     * Stream CSV ke browser.
     */
    public function downloadCsv(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $filename = "laporan-perbaikan-{$this->tahun}.csv";

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            // BOM untuk Excel UTF-8
            fputs($handle, "\xEF\xBB\xBF");

            // Header
            fputcsv($handle, [
                'No',
                'Kode Unit',
                'Nama Barang',
                'Lokasi',
                'Tanggal Rusak',
                'Status',
                'Biaya (Rp)',
                'Keluhan',
                'Catatan Teknisi',
                'Tanggal Selesai',
                'Dilaporkan Oleh',
            ]);

            $user    = Auth::user();
            $isAdmin = $user->role === 'super_admin';

            $query = Perbaikan::with(['unitBarang.barang', 'unitBarang.lokasi', 'user'])
                ->whereYear('tanggal_rusak', $this->tahun)
                ->orderBy('tanggal_rusak', 'desc');

            if (!$isAdmin && $user->lokasi_id) {
                $query->whereHas('unitBarang', fn ($q) => $q->where('lokasi_id', $user->lokasi_id));
            }

            $no = 1;
            foreach ($query->cursor() as $p) {
                $statusLabel = match ($p->status_perbaikan) {
                    'menunggu' => 'Menunggu Teknisi',
                    'proses'   => 'Sedang Diperbaiki',
                    'selesai'  => 'Selesai',
                    default    => $p->status_perbaikan,
                };

                fputcsv($handle, [
                    $no++,
                    $p->unitBarang?->kode_unit ?? '—',
                    $p->unitBarang?->barang?->nama_barang ?? '—',
                    $p->unitBarang?->lokasi?->nama_ruangan ?? '—',
                    $p->tanggal_rusak?->format('d/m/Y') ?? '—',
                    $statusLabel,
                    number_format($p->biaya ?? 0, 0, ',', '.'),
                    $p->keluhan ?? '',
                    $p->keterangan_teknisi ?? '',
                    $p->tanggal_selesai?->format('d/m/Y') ?? '—',
                    $p->user?->name ?? '—',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
