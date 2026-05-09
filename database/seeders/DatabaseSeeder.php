<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Lokasi;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\UnitBarang;
use App\Models\Perbaikan;
use App\Models\Pengadaan;
use App\Models\Peminjaman;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── LOKASI ────────────────────────────────────────────────────
        $lab1 = Lokasi::create(['nama_ruangan' => 'Lab TIK 1',       'keterangan' => 'Lantai 1 Gedung A — 40 komputer']);
        $lab2 = Lokasi::create(['nama_ruangan' => 'Lab TIK 2',       'keterangan' => 'Lantai 2 Gedung A — 40 komputer']);
        $lab3 = Lokasi::create(['nama_ruangan' => 'Lab Multimedia',  'keterangan' => 'Lantai 3 Gedung A — desain & editing']);
        $lab4 = Lokasi::create(['nama_ruangan' => 'Ruang Server',    'keterangan' => 'Server room — akses terbatas']);

        // ─── USERS ─────────────────────────────────────────────────────
        User::create([
            'name'      => 'Super Administrator',
            'email'     => 'admin@simlab.id',
            'password'  => Hash::make('password'),
            'role'      => 'super_admin',
            'lokasi_id' => null,
        ]);

        User::create([
            'name'      => 'Budi Santoso',
            'email'     => 'lab1@simlab.id',
            'password'  => Hash::make('password'),
            'role'      => 'pengurus',
            'lokasi_id' => $lab1->id,
        ]);

        User::create([
            'name'      => 'Siti Rahayu',
            'email'     => 'lab2@simlab.id',
            'password'  => Hash::make('password'),
            'role'      => 'pengurus',
            'lokasi_id' => $lab2->id,
        ]);

        User::create([
            'name'      => 'Andi Prasetyo',
            'email'     => 'multimedia@simlab.id',
            'password'  => Hash::make('password'),
            'role'      => 'pengurus',
            'lokasi_id' => $lab3->id,
        ]);

        // ─── KATEGORI ──────────────────────────────────────────────────
        $katKomputer   = Kategori::create(['nama_kategori' => 'Komputer & Laptop']);
        $katMonitor    = Kategori::create(['nama_kategori' => 'Monitor & Display']);
        $katJaringan   = Kategori::create(['nama_kategori' => 'Jaringan & Konektivitas']);
        $katPeriferal  = Kategori::create(['nama_kategori' => 'Periferal (Keyboard, Mouse)']);
        $katHabispakai = Kategori::create(['nama_kategori' => 'Alat Tulis & Habis Pakai']);

        // ─── BARANG (Master) ───────────────────────────────────────────
        $pc = Barang::create([
            'kode_barang'  => 'BRG-PC-001',
            'nama_barang'  => 'PC Desktop Core i5',
            'kategori_id'  => $katKomputer->id,
            'lokasi_id'    => $lab1->id,
            'jenis_barang' => 'aset',
            'stok'         => 0,
            'satuan'       => 'Unit',
            'deskripsi'    => 'PC Desktop Intel Core i5 Gen 10, RAM 8GB, SSD 256GB',
        ]);

        $monitor = Barang::create([
            'kode_barang'  => 'BRG-MON-001',
            'nama_barang'  => 'Monitor LED 22"',
            'kategori_id'  => $katMonitor->id,
            'lokasi_id'    => $lab1->id,
            'jenis_barang' => 'aset',
            'stok'         => 0,
            'satuan'       => 'Unit',
        ]);

        $laptop = Barang::create([
            'kode_barang'  => 'BRG-LPT-001',
            'nama_barang'  => 'Laptop Core i7 (Instruktur)',
            'kategori_id'  => $katKomputer->id,
            'lokasi_id'    => $lab2->id,
            'jenis_barang' => 'aset',
            'stok'         => 0,
            'satuan'       => 'Unit',
            'deskripsi'    => 'Laptop untuk instruktur, Core i7 Gen 12, RAM 16GB',
        ]);

        $printer = Barang::create([
            'kode_barang'  => 'BRG-PRN-001',
            'nama_barang'  => 'Printer Laser Inkjet',
            'kategori_id'  => $katPeriferal->id,
            'lokasi_id'    => $lab3->id,
            'jenis_barang' => 'aset',
            'stok'         => 0,
            'satuan'       => 'Unit',
        ]);

        $switch = Barang::create([
            'kode_barang'  => 'BRG-SW-001',
            'nama_barang'  => 'Switch 24-Port Managed',
            'kategori_id'  => $katJaringan->id,
            'lokasi_id'    => $lab4->id,
            'jenis_barang' => 'aset',
            'stok'         => 0,
            'satuan'       => 'Unit',
        ]);

        $kertas = Barang::create([
            'kode_barang'  => 'BRG-KRT-001',
            'nama_barang'  => 'Kertas A4 80gsm',
            'kategori_id'  => $katHabispakai->id,
            'lokasi_id'    => $lab1->id,
            'jenis_barang' => 'habis_pakai',
            'stok'         => 25,
            'satuan'       => 'Rim',
        ]);

        $tinta = Barang::create([
            'kode_barang'  => 'BRG-TNT-001',
            'nama_barang'  => 'Tinta Printer (Black)',
            'kategori_id'  => $katHabispakai->id,
            'lokasi_id'    => $lab3->id,
            'jenis_barang' => 'habis_pakai',
            'stok'         => 8,
            'satuan'       => 'Botol',
        ]);

        // ─── UNIT BARANG ───────────────────────────────────────────────
        $units = [];

        // Lab 1 — 8 PC + 8 Monitor
        for ($i = 1; $i <= 8; $i++) {
            $kondisi = $i === 3 ? 'rusak' : ($i === 7 ? 'perbaikan' : 'normal');
            $units[] = UnitBarang::create([
                'barang_id'        => $pc->id,
                'lokasi_id'        => $lab1->id,
                'kode_unit'        => "PC-LAB1-{$i}",
                'nomor_seri'       => "SN-INTEL-L1-{$i}",
                'kondisi'          => $kondisi,
                'tanggal_pengadaan'=> now()->subYears(2)->subDays($i * 15),
            ]);
            $units[] = UnitBarang::create([
                'barang_id'        => $monitor->id,
                'lokasi_id'        => $lab1->id,
                'kode_unit'        => "MON-LAB1-{$i}",
                'kondisi'          => $i === 5 ? 'rusak' : 'normal',
                'tanggal_pengadaan'=> now()->subYears(2)->subDays($i * 12),
            ]);
        }

        // Lab 2 — 6 PC
        for ($i = 1; $i <= 6; $i++) {
            $units[] = UnitBarang::create([
                'barang_id'        => $pc->id,
                'lokasi_id'        => $lab2->id,
                'kode_unit'        => "PC-LAB2-{$i}",
                'kondisi'          => $i === 2 ? 'rusak' : 'normal',
                'tanggal_pengadaan'=> now()->subYear()->subDays($i * 20),
            ]);
        }

        // Lab 2 — 2 Laptop instruktur
        for ($i = 1; $i <= 2; $i++) {
            $units[] = UnitBarang::create([
                'barang_id'  => $laptop->id,
                'lokasi_id'  => $lab2->id,
                'kode_unit'  => "LPT-LAB2-{$i}",
                'kondisi'    => 'normal',
                'tanggal_pengadaan' => now()->subMonths(10),
            ]);
        }

        // Lab 3 — 2 Printer
        for ($i = 1; $i <= 2; $i++) {
            $units[] = UnitBarang::create([
                'barang_id'  => $printer->id,
                'lokasi_id'  => $lab3->id,
                'kode_unit'  => "PRN-LAB3-{$i}",
                'kondisi'    => $i === 1 ? 'perbaikan' : 'normal',
                'tanggal_pengadaan' => now()->subYears(3),
            ]);
        }

        // Ruang Server — 2 Switch
        for ($i = 1; $i <= 2; $i++) {
            $units[] = UnitBarang::create([
                'barang_id'  => $switch->id,
                'lokasi_id'  => $lab4->id,
                'kode_unit'  => "SW-SERVER-{$i}",
                'kondisi'    => 'normal',
                'tanggal_pengadaan' => now()->subYears(4),
            ]);
        }

        // ─── PERBAIKAN (history + aktif) ───────────────────────────────
        $adminUser = User::where('email', 'admin@simlab.id')->first();
        $pengurusLab1 = User::where('email', 'lab1@simlab.id')->first();
        $pengurusLab2 = User::where('email', 'lab2@simlab.id')->first();

        // PC-LAB1-3 — rusak, belum ditangani
        $pcLab1No3 = UnitBarang::where('kode_unit', 'PC-LAB1-3')->first();
        Perbaikan::create([
            'unit_barang_id'    => $pcLab1No3->id,
            'user_id'           => $pengurusLab1->id,
            'tanggal_rusak'     => now()->subDays(5),
            'status_perbaikan'  => 'menunggu',
            'biaya'             => 0,
            'keluhan'           => 'Komputer tidak mau menyala. Sudah dicek power supply kemungkinan rusak.',
        ]);

        // PC-LAB1-7 — sedang diperbaiki
        $pcLab1No7 = UnitBarang::where('kode_unit', 'PC-LAB1-7')->first();
        Perbaikan::create([
            'unit_barang_id'    => $pcLab1No7->id,
            'user_id'           => $pengurusLab1->id,
            'tanggal_rusak'     => now()->subDays(12),
            'status_perbaikan'  => 'proses',
            'biaya'             => 250000,
            'keluhan'           => 'Layar blank, tidak ada tampilan saat dinyalakan.',
            'keterangan_teknisi'=> 'VGA card rusak, sudah dipesan pengganti.',
        ]);

        // MON-LAB1-5 — rusak, belum ditangani
        $monLab1No5 = UnitBarang::where('kode_unit', 'MON-LAB1-5')->first();
        Perbaikan::create([
            'unit_barang_id'    => $monLab1No5->id,
            'user_id'           => $pengurusLab1->id,
            'tanggal_rusak'     => now()->subDays(3),
            'status_perbaikan'  => 'menunggu',
            'biaya'             => 0,
            'keluhan'           => 'Monitor flickering dan ada garis horizontal di layar.',
        ]);

        // PC-LAB2-2 — rusak, baru dilaporkan
        $pcLab2No2 = UnitBarang::where('kode_unit', 'PC-LAB2-2')->first();
        Perbaikan::create([
            'unit_barang_id'   => $pcLab2No2->id,
            'user_id'          => $pengurusLab2->id,
            'tanggal_rusak'    => now()->subDay(),
            'status_perbaikan' => 'menunggu',
            'biaya'            => 0,
            'keluhan'          => 'Keyboard tidak berfungsi, beberapa tombol mati.',
        ]);

        // PRN-LAB3-1 — sedang diperbaiki
        $prnLab3No1 = UnitBarang::where('kode_unit', 'PRN-LAB3-1')->first();
        Perbaikan::create([
            'unit_barang_id'   => $prnLab3No1->id,
            'user_id'          => $adminUser->id,
            'tanggal_rusak'    => now()->subDays(8),
            'status_perbaikan' => 'proses',
            'biaya'            => 150000,
            'keluhan'          => 'Printer paper jam terus, mekanisme feeder rusak.',
            'keterangan_teknisi' => 'Roller feeder diganti, sedang menunggu sparepart.',
        ]);

        // ── Riwayat perbaikan selesai (history tahun lalu) ──
        $historicalData = [
            ['kode' => 'PC-LAB1-1', 'bulan_lalu' => 14, 'biaya' => 350000, 'keluhan' => 'HDD bad sector, perlu diganti.', 'catatan' => 'HDD 500GB baru dipasang.'],
            ['kode' => 'PC-LAB1-2', 'bulan_lalu' => 10, 'biaya' => 120000, 'keluhan' => 'Fan processor berisik dan panas berlebih.', 'catatan' => 'Fan diganti, thermal paste diaplikasikan ulang.'],
            ['kode' => 'PC-LAB1-4', 'bulan_lalu' =>  8, 'biaya' => 200000, 'keluhan' => 'RAM sering crash BSoD.', 'catatan' => 'RAM 4GB diganti, sistem stabil kembali.'],
            ['kode' => 'PC-LAB2-1', 'bulan_lalu' =>  6, 'biaya' => 450000, 'keluhan' => 'Motherboard terbakar, bau hangus.', 'catatan' => 'Motherboard diganti total.'],
            ['kode' => 'PC-LAB2-3', 'bulan_lalu' =>  4, 'biaya' =>  80000, 'keluhan' => 'Tombol power macet, harus ditekan keras.', 'catatan' => 'Tombol power dibersihkan dan dilumasi.'],
            ['kode' => 'MON-LAB1-2','bulan_lalu' =>  3, 'biaya' => 175000, 'keluhan' => 'Backlight mati, layar gelap total.', 'catatan' => 'Inverter backlight diganti.'],
        ];

        foreach ($historicalData as $h) {
            $unit = UnitBarang::where('kode_unit', $h['kode'])->first();
            if ($unit) {
                // Gunakan query builder agar tidak trigger booted() yg ubah kondisi
                \Illuminate\Support\Facades\DB::table('perbaikans')->insert([
                    'unit_barang_id'     => $unit->id,
                    'user_id'            => $adminUser->id,
                    'tanggal_rusak'      => now()->subMonths($h['bulan_lalu']),
                    'tanggal_selesai'    => now()->subMonths($h['bulan_lalu'])->addDays(7),
                    'status_perbaikan'   => 'selesai',
                    'biaya'              => $h['biaya'],
                    'keluhan'            => $h['keluhan'],
                    'keterangan_teknisi' => $h['catatan'],
                    'created_at'         => now()->subMonths($h['bulan_lalu']),
                    'updated_at'         => now()->subMonths($h['bulan_lalu'])->addDays(7),
                ]);
            }
        }

        $this->command->info('✅ Seeder selesai!');

        // ─── PENGADAAN (demo: campuran status) ─────────────────────────
        $pengurusMM = User::where('email', 'multimedia@simlab.id')->first();

        \Illuminate\Support\Facades\DB::table('pengadaans')->insert([
            // Lab TIK 1 — menunggu review
            [
                'user_id'        => $pengurusLab1->id,
                'lokasi_id'      => $lab1->id,
                'nama_barang'    => 'PC Desktop Core i5 Gen 13',
                'spesifikasi'    => 'RAM 16GB DDR4, SSD 512GB NVMe, Windows 11 Pro',
                'jumlah'         => 5,
                'estimasi_harga' => 25000000,
                'satuan'         => 'Unit',
                'alasan'         => '5 unit PC lama (2019) sudah sering rusak dan tidak ekonomis lagi untuk diperbaiki. Diperlukan penggantian untuk kelancaran praktikum semester depan.',
                'link_referensi' => 'https://tokopedia.com/example-pc',
                'status'         => 'menunggu',
                'catatan_admin'  => null,
                'harga_realisasi'=> null,
                'tanggal_realisasi' => null,
                'created_at'     => now()->subDays(3),
                'updated_at'     => now()->subDays(3),
            ],
            // Lab TIK 2 — sudah disetujui
            [
                'user_id'        => $pengurusLab2->id,
                'lokasi_id'      => $lab2->id,
                'nama_barang'    => 'Monitor LED 24" IPS',
                'spesifikasi'    => 'Resolusi 1920x1080, Response time 1ms, HDMI + VGA',
                'jumlah'         => 10,
                'estimasi_harga' => 18000000,
                'satuan'         => 'Unit',
                'alasan'         => 'Monitor Lab TIK 2 sudah berusia 5+ tahun, sebagian besar backlight mulai redup. Perlu penggantian bertahap.',
                'link_referensi' => null,
                'status'         => 'disetujui',
                'catatan_admin'  => 'Disetujui. Silakan koordinasi dengan bagian pengadaan kampus untuk proses pembelian.',
                'harga_realisasi'=> null,
                'tanggal_realisasi' => null,
                'created_at'     => now()->subDays(10),
                'updated_at'     => now()->subDays(5),
            ],
            // Lab Multimedia — sudah selesai
            [
                'user_id'        => $pengurusMM->id,
                'lokasi_id'      => $lab3->id,
                'nama_barang'    => 'Tinta Printer Epson L3210 (Color Set)',
                'spesifikasi'    => 'Set 4 warna: Hitam, Cyan, Magenta, Kuning',
                'jumlah'         => 10,
                'estimasi_harga' => 1500000,
                'satuan'         => 'Set',
                'alasan'         => 'Stok tinta hampir habis, printer multimedia digunakan hampir setiap hari untuk print laporan dan poster mahasiswa.',
                'link_referensi' => null,
                'status'         => 'selesai',
                'catatan_admin'  => 'Sudah dibeli dan diterima. Stok tinta sudah diserahkan ke pengurus lab.',
                'harga_realisasi'=> 1450000,
                'tanggal_realisasi' => now()->subDays(2),
                'created_at'     => now()->subDays(20),
                'updated_at'     => now()->subDays(2),
            ],
            // Lab TIK 1 — ditolak
            [
                'user_id'        => $pengurusLab1->id,
                'lokasi_id'      => $lab1->id,
                'nama_barang'    => 'Kursi Ergonomis Baru',
                'spesifikasi'    => 'Kursi gaming dengan sandaran punggung tinggi',
                'jumlah'         => 40,
                'estimasi_harga' => 60000000,
                'satuan'         => 'Unit',
                'alasan'         => 'Kursi lama sudah tidak nyaman untuk sesi praktikum panjang.',
                'link_referensi' => null,
                'status'         => 'ditolak',
                'catatan_admin'  => 'Anggaran tahun ini tidak mencukupi untuk pengadaan furnitur. Diusulkan kembali di anggaran tahun depan.',
                'harga_realisasi'=> null,
                'tanggal_realisasi' => null,
                'created_at'     => now()->subDays(30),
                'updated_at'     => now()->subDays(25),
            ],
        ]);

        // ─── PEMINJAMAN (demo: aktif & sudah kembali) ──────────────────
        // Ambil beberapa unit normal untuk dipinjam
        $unitPinjam1 = UnitBarang::where('kode_unit', 'LPT-LAB2-1')->first();
        $unitPinjam2 = UnitBarang::where('kode_unit', 'LPT-LAB2-2')->first();
        $unitPinjam3 = UnitBarang::where('kode_unit', 'PC-LAB1-1')->first();

        if ($unitPinjam1) {
            // Peminjaman aktif — masih dipinjam
            \Illuminate\Support\Facades\DB::table('peminjamans')->insert([
                'unit_barang_id'    => $unitPinjam1->id,
                'user_id'           => $pengurusLab2->id,
                'nama_peminjam'     => 'Ahmad Fauzi',
                'identitas_peminjam'=> '2021101045',
                'jenis_peminjam'    => 'mahasiswa',
                'kontak'            => '081234567890',
                'keperluan'         => 'Presentasi Tugas Akhir Sidang Skripsi, 10 Mei 2026',
                'tanggal_pinjam'    => now()->subDays(2),
                'batas_kembali'     => now()->addDays(5),
                'tanggal_kembali'   => null,
                'status'            => 'dipinjam',
                'catatan_kembali'   => null,
                'created_at'        => now()->subDays(2),
                'updated_at'        => now()->subDays(2),
            ]);
            // Update status unit ke dipinjam
            $unitPinjam1->update(['status_ketersediaan' => 'dipinjam']);
        }

        if ($unitPinjam2) {
            // Peminjaman terlambat — lewat batas kembali
            \Illuminate\Support\Facades\DB::table('peminjamans')->insert([
                'unit_barang_id'    => $unitPinjam2->id,
                'user_id'           => $pengurusLab2->id,
                'nama_peminjam'     => 'Dr. Hendra Wijaya, M.T.',
                'identitas_peminjam'=> 'NIP.198501012010011001',
                'jenis_peminjam'    => 'dosen',
                'kontak'            => '081298765432',
                'keperluan'         => 'Workshop IoT untuk mahasiswa Teknik Informatika S2',
                'tanggal_pinjam'    => now()->subDays(10),
                'batas_kembali'     => now()->subDays(3), // Sudah lewat!
                'tanggal_kembali'   => null,
                'status'            => 'dipinjam',
                'catatan_kembali'   => null,
                'created_at'        => now()->subDays(10),
                'updated_at'        => now()->subDays(10),
            ]);
            $unitPinjam2->update(['status_ketersediaan' => 'dipinjam']);
        }

        if ($unitPinjam3) {
            // Peminjaman sudah selesai / dikembalikan
            \Illuminate\Support\Facades\DB::table('peminjamans')->insert([
                'unit_barang_id'    => $unitPinjam3->id,
                'user_id'           => $pengurusLab1->id,
                'nama_peminjam'     => 'Rina Kartika',
                'identitas_peminjam'=> '2022201033',
                'jenis_peminjam'    => 'mahasiswa',
                'kontak'            => '085678901234',
                'keperluan'         => 'Kompetisi Programming tingkat provinsi',
                'tanggal_pinjam'    => now()->subDays(20),
                'batas_kembali'     => now()->subDays(15),
                'tanggal_kembali'   => now()->subDays(15),
                'status'            => 'dikembalikan',
                'catatan_kembali'   => 'Barang dikembalikan dalam kondisi baik, bersih.',
                'created_at'        => now()->subDays(20),
                'updated_at'        => now()->subDays(15),
            ]);
            // Unit ini sudah dikembalikan, tetap tersedia
        }


        $this->command->table(
            ['Role', 'Email', 'Password', 'Lab'],
            [
                ['Super Admin', 'admin@simlab.id',      'password', 'Semua Lab'],
                ['Pengurus',    'lab1@simlab.id',        'password', 'Lab TIK 1'],
                ['Pengurus',    'lab2@simlab.id',        'password', 'Lab TIK 2'],
                ['Pengurus',    'multimedia@simlab.id',  'password', 'Lab Multimedia'],
            ]
        );
    }
}
