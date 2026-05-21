<?php

namespace Database\Seeders;

use App\Models\Pinjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PinjamanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['toko' => 'Toko Bu Sari',   'jumlah' => 5000000,  'tenor' => '6 Bulan',  'tenor_bulan' => 6,  'tujuan' => 'Tambah stok produk',    'status' => 'pending',   'tanggal' => '2024-03-01'],
            ['toko' => 'Rajut Cantik',   'jumlah' => 3000000,  'tenor' => '3 Bulan',  'tenor_bulan' => 3,  'tujuan' => 'Beli alat produksi',     'status' => 'pending',   'tanggal' => '2024-02-28'],
            ['toko' => 'Dapur Mama',     'jumlah' => 7500000,  'tenor' => '12 Bulan', 'tenor_bulan' => 12, 'tujuan' => 'Ekspansi usaha',         'status' => 'disetujui', 'tanggal' => '2024-02-25'],
            ['toko' => 'Kue Nyoklat',    'jumlah' => 10000000, 'tenor' => '6 Bulan',  'tenor_bulan' => 6,  'tujuan' => 'Renovasi toko',          'status' => 'disetujui', 'tanggal' => '2024-02-20'],
            ['toko' => 'Brownies Mantul','jumlah' => 4000000,  'tenor' => '4 Bulan',  'tenor_bulan' => 4,  'tujuan' => 'Modal kerja',            'status' => 'ditolak',   'tanggal' => '2024-02-15'],
            ['toko' => 'Tenun Jaya',     'jumlah' => 6000000,  'tenor' => '6 Bulan',  'tenor_bulan' => 6,  'tujuan' => 'Beli bahan baku',        'status' => 'disetujui', 'tanggal' => '2024-02-10'],
            ['toko' => 'Green Clean',    'jumlah' => 2500000,  'tenor' => '3 Bulan',  'tenor_bulan' => 3,  'tujuan' => 'Peralatan kebersihan',   'status' => 'disetujui', 'tanggal' => '2024-02-05'],
            ['toko' => 'Go Green Craft', 'jumlah' => 3500000,  'tenor' => '6 Bulan',  'tenor_bulan' => 6,  'tujuan' => 'Modal usaha',            'status' => 'ditolak',   'tanggal' => '2024-02-01'],
        ];

        foreach ($data as $row) {
            $user = User::where('nama_toko', $row['toko'])->first();
            if (!$user) continue;

            Pinjaman::create([
                'user_id'           => $user->id,
                'jumlah'            => $row['jumlah'],
                'tenor'             => $row['tenor'],
                'tenor_bulan'       => $row['tenor_bulan'],
                'tujuan'            => $row['tujuan'],
                'status'            => $row['status'],
                'tanggal_pengajuan' => $row['tanggal'],
            ]);
        }
    }
}
