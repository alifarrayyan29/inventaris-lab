<x-filament-panels::page>
<style>
/* Stat Cards */
.lp-card{border-radius:1rem;padding:1.25rem;border:1px solid;transition:.2s}
.lp-violet{background:#f5f3ff;border-color:#c4b5fd}.dark .lp-violet{background:rgba(46,16,101,.5);border-color:rgba(109,40,217,.4)}
.lp-violet .lp-title{color:#7c3aed}.dark .lp-violet .lp-title{color:#c4b5fd}
.lp-violet .lp-val{color:#2e1065}.dark .lp-violet .lp-val{color:#ede9fe}
.lp-violet .lp-sub{color:#8b5cf6}.dark .lp-violet .lp-sub{color:#a78bfa}

.lp-red{background:#fff1f2;border-color:#fecaca}.dark .lp-red{background:rgba(69,10,10,.5);border-color:rgba(185,28,28,.4)}
.lp-red .lp-title{color:#dc2626}.dark .lp-red .lp-title{color:#fca5a5}
.lp-red .lp-val{color:#7f1d1d}.dark .lp-red .lp-val{color:#fee2e2}
.lp-red .lp-sub{color:#ef4444}.dark .lp-red .lp-sub{color:#f87171}

.lp-amber{background:#fffbeb;border-color:#fde68a}.dark .lp-amber{background:rgba(69,37,10,.5);border-color:rgba(180,83,9,.4)}
.lp-amber .lp-title{color:#d97706}.dark .lp-amber .lp-title{color:#fcd34d}
.lp-amber .lp-val{color:#78350f}.dark .lp-amber .lp-val{color:#fef3c7}
.lp-amber .lp-sub{color:#f59e0b}.dark .lp-amber .lp-sub{color:#fbbf24}

.lp-green{background:#f0fdf4;border-color:#bbf7d0}.dark .lp-green{background:rgba(5,46,22,.5);border-color:rgba(21,128,61,.4)}
.lp-green .lp-title{color:#16a34a}.dark .lp-green .lp-title{color:#86efac}
.lp-green .lp-val{color:#14532d}.dark .lp-green .lp-val{color:#dcfce7}
.lp-green .lp-sub{color:#22c55e}.dark .lp-green .lp-sub{color:#4ade80}

/* Table */
.lp-panel{border-radius:1rem;border:1px solid;overflow:hidden}
.lp-panel{background:#fff;border-color:#e5e7eb}.dark .lp-panel{background:#111827;border-color:#374151}
.lp-panel-head{padding:.875rem 1.25rem;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;gap:.75rem}
.dark .lp-panel-head{border-bottom-color:#1f2937}
.lp-panel-head h3{font-size:.875rem;font-weight:700;color:#111827;margin:0}.dark .lp-panel-head h3{color:#f9fafb}
.lp-panel-head p{font-size:.75rem;color:#6b7280;margin:.2rem 0 0}.dark .lp-panel-head p{color:#9ca3af}
.lp-icon{width:2.25rem;height:2.25rem;border-radius:.625rem;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}
.lp-row{padding:.875rem 1.25rem;display:flex;align-items:center;gap:.75rem;border-bottom:1px solid #f9fafb;transition:background .15s}
.dark .lp-row{border-bottom-color:#1f2937}
.lp-row:hover{background:#f9fafb}.dark .lp-row:hover{background:#1f2937}
.lp-row:last-child{border-bottom:none}
.lp-kode{font-family:monospace;font-weight:700;font-size:.875rem;color:#111827}.dark .lp-kode{color:#f9fafb}
.lp-name{font-size:.75rem;color:#6b7280;margin:.15rem 0 0}.dark .lp-name{color:#9ca3af}
.lp-badge{padding:.15rem .5rem;border-radius:.375rem;font-size:.7rem;font-weight:600;display:inline-block}
.badge-violet{background:#ede9fe;color:#6d28d9}.dark .badge-violet{background:rgba(109,40,217,.3);color:#c4b5fd}
.badge-red{background:#fee2e2;color:#b91c1c}.dark .badge-red{background:rgba(185,28,28,.3);color:#fca5a5}
.lp-rank{width:1.75rem;height:1.75rem;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;background:#f3f4f6;color:#9ca3af}
.dark .lp-rank{background:#1f2937;color:#6b7280}
.lp-bar-wrap{height:.375rem;border-radius:999px;background:#f3f4f6;overflow:hidden;flex:1}
.dark .lp-bar-wrap{background:#1f2937}
.lp-bar-red{height:100%;border-radius:999px;background:linear-gradient(90deg,#f87171,#ef4444)}
.lp-bar-amber{height:100%;border-radius:999px;background:linear-gradient(90deg,#fbbf24,#f59e0b)}
.lp-biaya{font-size:.75rem;font-weight:700;white-space:nowrap;color:#dc2626}.dark .lp-biaya{color:#f87171}
.lp-rusak-red{color:#dc2626}.dark .lp-rusak-red{color:#f87171}
.lp-rusak-amber{color:#d97706}.dark .lp-rusak-amber{color:#fbbf24}
.lp-note{border-radius:1rem;padding:1.125rem 1.25rem;display:flex;gap:.75rem;align-items:flex-start}
.lp-note{background:#fffbeb;border:1px solid #fde68a}.dark .lp-note{background:rgba(69,37,10,.4);border-color:rgba(180,83,9,.3)}
.lp-note-title{font-size:.875rem;font-weight:700;color:#92400e;margin-bottom:.3rem}.dark .lp-note-title{color:#fcd34d}
.lp-note-text{font-size:.8rem;line-height:1.6;color:#78350f}.dark .lp-note-text{color:#fde68a}
.lp-select{border-radius:.5rem;border:1px solid #d1d5db;background:#fff;color:#111827;padding:.4rem .75rem;font-size:.875rem;font-weight:600}
.dark .lp-select{border-color:#4b5563;background:#1f2937;color:#f9fafb}
.lp-empty{padding:3rem;text-align:center;font-size:.875rem;color:#9ca3af}
</style>

{{-- HEADER --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:1.75rem">
    <div>
        <h2 style="font-size:1.125rem;font-weight:800;display:flex;align-items:center;gap:.5rem;margin:0;color:inherit">
            <span style="background:linear-gradient(135deg,#7c3aed,#a78bfa);width:2.25rem;height:2.25rem;border-radius:.625rem;display:flex;align-items:center;justify-content:center;font-size:1rem;color:white">📊</span>
            Laporan Maintenance Tahunan
        </h2>
        <p style="margin:.4rem 0 0 2.75rem;font-size:.8rem;color:#6b7280">Analisis biaya dan frekuensi kerusakan aset laboratorium</p>
    </div>
    <div style="display:flex;align-items:center;gap:.75rem">
        <label style="font-size:.8rem;font-weight:600;color:#6b7280">Tahun</label>
        <select wire:model.live="tahun" class="lp-select">
            @foreach ($this->daftarTahun as $val => $label)
                <option value="{{ $val }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- STAT CARDS --}}
@php $s = $this->summary; @endphp
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.75rem">

    <div class="lp-card lp-violet">
        <p class="lp-title" style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.6rem">📋 Total Kejadian</p>
        <p class="lp-val" style="font-size:2.5rem;font-weight:900;line-height:1;margin-bottom:.35rem">{{ number_format($s['total_kejadian']) }}</p>
        <p class="lp-sub" style="font-size:.72rem">Laporan masuk {{ $this->tahun }}</p>
    </div>

    <div class="lp-card lp-red">
        <p class="lp-title" style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.6rem">💸 Total Biaya</p>
        <p class="lp-val" style="font-size:1.4rem;font-weight:900;line-height:1.2;margin-bottom:.35rem">Rp {{ number_format($s['total_biaya'],0,',','.') }}</p>
        <p class="lp-sub" style="font-size:.72rem">Pengeluaran perbaikan</p>
    </div>

    <div class="lp-card lp-amber">
        <p class="lp-title" style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.6rem">⏳ Masih Proses</p>
        <p class="lp-val" style="font-size:2.5rem;font-weight:900;line-height:1;margin-bottom:.35rem">{{ number_format($s['masih_proses']) }}</p>
        <p class="lp-sub" style="font-size:.72rem">Menunggu / dikerjakan</p>
    </div>

    <div class="lp-card lp-green">
        <p class="lp-title" style="font-size:.65rem;font-weight:800;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.6rem">✅ Selesai</p>
        <p class="lp-val" style="font-size:2.5rem;font-weight:900;line-height:1;margin-bottom:.35rem">{{ number_format($s['sudah_selesai']) }}</p>
        <p class="lp-sub" style="font-size:.72rem">Kembali kondisi normal</p>
    </div>
</div>

{{-- TABLES --}}
@php
    $maxBiaya = $this->unitTermahal->max('total_biaya') ?: 1;
    $maxRusak = $this->unitSeringRusak->max('jumlah_perbaikan') ?: 1;
@endphp
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem">

    {{-- Tabel Termahal --}}
    <div class="lp-panel">
        <div class="lp-panel-head">
            <div class="lp-icon" style="background:#fee2e2">💸</div>
            <div>
                <h3>10 Aset Biaya Tertinggi</h3>
                <p>Pertimbangkan penggantian jika biaya terlalu tinggi</p>
            </div>
        </div>
        @forelse ($this->unitTermahal as $i => $unit)
            <div class="lp-row">
                @if($i<3)
                    <span style="font-size:1.25rem;flex-shrink:0">{{ ['🥇','🥈','🥉'][$i] }}</span>
                @else
                    <span class="lp-rank">{{ $i+1 }}</span>
                @endif
                <div style="flex:1;min-width:0">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.35rem;margin-bottom:.2rem">
                        <span class="lp-kode">{{ $unit->kode_unit }}</span>
                        <span class="lp-badge badge-violet">{{ $unit->lokasi?->nama_ruangan ?? '—' }}</span>
                        @if($unit->jumlah_perbaikan >= 3)
                            <span class="lp-badge badge-red">⚠ {{ $unit->jumlah_perbaikan }}x rusak</span>
                        @endif
                    </div>
                    <p class="lp-name">{{ $unit->barang?->nama_barang ?? '—' }}</p>
                    <div style="display:flex;align-items:center;gap:.5rem;margin-top:.4rem">
                        <div class="lp-bar-wrap">
                            <div class="lp-bar-red" style="width:{{ round(($unit->total_biaya/$maxBiaya)*100) }}%"></div>
                        </div>
                        <span class="lp-biaya">Rp {{ number_format($unit->total_biaya,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="lp-empty">📭 Tidak ada data perbaikan di tahun {{ $this->tahun }}</div>
        @endforelse
    </div>

    {{-- Tabel Sering Rusak --}}
    <div class="lp-panel">
        <div class="lp-panel-head">
            <div class="lp-icon" style="background:#fef3c7">🔧</div>
            <div>
                <h3>10 Aset Paling Sering Rusak</h3>
                <p>Jadwalkan perawatan berkala untuk aset berisiko tinggi</p>
            </div>
        </div>
        @forelse ($this->unitSeringRusak as $i => $unit)
            <div class="lp-row">
                @if($i<3)
                    <span style="font-size:1.25rem;flex-shrink:0">{{ ['🥇','🥈','🥉'][$i] }}</span>
                @else
                    <span class="lp-rank">{{ $i+1 }}</span>
                @endif
                <div style="flex:1;min-width:0">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.35rem;margin-bottom:.2rem">
                        <span class="lp-kode">{{ $unit->kode_unit }}</span>
                        <span class="lp-badge badge-violet">{{ $unit->lokasi?->nama_ruangan ?? '—' }}</span>
                        @if($unit->jumlah_perbaikan >= 3)
                            <span class="lp-badge badge-red">⚠ Evaluasi!</span>
                        @endif
                    </div>
                    <p class="lp-name">{{ $unit->barang?->nama_barang ?? '—' }}</p>
                    <div style="display:flex;align-items:center;gap:.5rem;margin-top:.4rem">
                        <div class="lp-bar-wrap">
                            <div class="{{ $unit->jumlah_perbaikan >= 3 ? 'lp-bar-red' : 'lp-bar-amber' }}"
                                 style="width:{{ round(($unit->jumlah_perbaikan/$maxRusak)*100) }}%"></div>
                        </div>
                        <span class="{{ $unit->jumlah_perbaikan >= 3 ? 'lp-rusak-red' : 'lp-rusak-amber' }}"
                              style="font-size:.75rem;font-weight:700;white-space:nowrap">
                            {{ $unit->jumlah_perbaikan }}x rusak
                        </span>
                    </div>
                    <p class="lp-name" style="margin-top:.25rem">Biaya: Rp {{ number_format($unit->total_biaya??0,0,',','.') }}</p>
                </div>
            </div>
        @empty
            <div class="lp-empty">📭 Tidak ada data perbaikan di tahun {{ $this->tahun }}</div>
        @endforelse
    </div>
</div>

{{-- REKOMENDASI --}}
<div class="lp-note">
    <div class="lp-icon" style="background:#fde68a;flex-shrink:0">💡</div>
    <div>
        <p class="lp-note-title">Panduan Evaluasi Aset</p>
        <p class="lp-note-text">
            Aset yang sudah rusak <strong>3 kali atau lebih</strong> dalam setahun ditandai ⚠ dan
            sebaiknya dijadwalkan untuk <strong>penggantian atau perawatan preventif</strong>
            agar tidak mengganggu operasional lab. Laporkan ke kepala lab untuk evaluasi anggaran.
        </p>
    </div>
</div>

</x-filament-panels::page>
