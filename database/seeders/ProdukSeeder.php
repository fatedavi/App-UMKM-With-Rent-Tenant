<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['toko' => 'Toko Bu Sari',    'nama' => 'Keripik Singkong Original', 'harga' => 25000,  'kategori' => 'Makanan',          'stok' => 150, 'foto' => 'https://picsum.photos/seed/produk1/400/300', 'deskripsi' => 'Keripik singkong renyah dengan bumbu original pilihan'],
            ['toko' => 'Rajut Cantik',    'nama' => 'Scraft Rajut Modern',        'harga' => 85000,  'kategori' => 'Kerajinan',        'stok' => 45,  'foto' => 'https://picsum.photos/seed/produk2/400/300', 'deskripsi' => 'Scraft rajut dengan desain modern dan elegan'],
            ['toko' => 'Dapur Mama',      'nama' => 'Nugget Ayam Homemade',       'harga' => 45000,  'kategori' => 'Makanan',          'stok' => 80,  'foto' => 'https://picsum.photos/seed/produk3/400/300', 'deskripsi' => 'Nugget ayam homemade tanpa pengawet, 100% daging ayam pilihan'],
            ['toko' => 'Green Clean',     'nama' => 'Sabun Cuci Organik',         'harga' => 35000,  'kategori' => 'Kebutuhan Rumah',  'stok' => 200, 'foto' => 'https://picsum.photos/seed/produk4/400/300', 'deskripsi' => 'Sabun cuci laundry organik ramah lingkungan'],
            ['toko' => 'Kue Nyoklat',     'nama' => 'Kue Lapis Legit',            'harga' => 120000, 'kategori' => 'Makanan',          'stok' => 25,  'foto' => 'https://picsum.photos/seed/produk5/400/300', 'deskripsi' => 'Kue lapis legit premium dengan 18 lapisan'],
            ['toko' => 'Toko Bu Budi',    'nama' => 'Tas Kanvas Custom',          'harga' => 95000,  'kategori' => 'Fashion',          'stok' => 35,  'foto' => 'https://picsum.photos/seed/produk6/400/300', 'deskripsi' => 'Tas kanvas dengan desain custom sesuai keinginan'],
            ['toko' => 'Dapur Organik',   'nama' => 'Selai Nanas Home Made',      'harga' => 28000,  'kategori' => 'Makanan',          'stok' => 100, 'foto' => 'https://picsum.photos/seed/produk7/400/300', 'deskripsi' => 'Selai nanas homemade tanpa pemanis buatan'],
            ['toko' => 'Tenun Jaya',      'nama' => 'Lampion Tenun',              'harga' => 150000, 'kategori' => 'Kerajinan',        'stok' => 20,  'foto' => 'https://picsum.photos/seed/produk8/400/300', 'deskripsi' => 'Lampion tenun tangan dengan motif tradisional'],
            ['toko' => 'Brownies Mantul', 'nama' => 'Brownies Kukus',             'harga' => 55000,  'kategori' => 'Makanan',          'stok' => 60,  'foto' => 'https://picsum.photos/seed/produk9/400/300', 'deskripsi' => 'Brownies kukus lembut dengan coklat premium'],
            ['toko' => 'Go Green Craft',  'nama' => 'Handycraft Limbah Kain',     'harga' => 45000,  'kategori' => 'Kerajinan',        'stok' => 55,  'foto' => 'https://picsum.photos/seed/produk10/400/300','deskripsi' => 'Kerajinan unik dari limbah kain berkualitas'],
        ];

        foreach ($data as $row) {
            $user = User::where('nama_toko', $row['toko'])->first();
            if (!$user) continue;

            Produk::create([
                'user_id'   => $user->id,
                'nama'      => $row['nama'],
                'deskripsi' => $row['deskripsi'],
                'harga'     => $row['harga'],
                'kategori'  => $row['kategori'],
                'stok'      => $row['stok'],
                'foto'      => $row['foto'],
            ]);
        }
    }
}
