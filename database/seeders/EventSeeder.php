<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'nama'           => 'Bazar Ramadan Medokan Ayu 2024',
                'deskripsi'      => 'Bazar ramadan dengan partisipasi 50+ UMKM lokal, berbagai promo dan diskon spesial.',
                'lokasi'         => 'Halaman Balaidesa Medokan Ayu',
                'alamat'         => 'Jl. Medokan Ayu No. 1, Rungkut, Surabaya',
                'tanggal_mulai'  => '2024-03-15',
                'tanggal_selesai'=> '2024-03-20',
                'penyelenggara'  => 'Kelurahan Medokan Ayu',
                'poster'         => 'https://picsum.photos/seed/event1/600/400',
                'harga_stand'    => 500000,
                'status'         => 'selesai',
            ],
            [
                'nama'           => 'Festival Kuliner Nusantara',
                'deskripsi'      => 'Festival kuliner dengan stand dari berbagai daerah, kuliner khas Medokan Ayu juga hadir.',
                'lokasi'         => 'Jl. Medokan Ayu Raya',
                'alamat'         => 'Jl. Medokan Ayu Raya, Rungkut, Surabaya',
                'tanggal_mulai'  => '2024-11-10',
                'tanggal_selesai'=> '2024-11-12',
                'penyelenggara'  => 'Dinas UMKM Surabaya',
                'poster'         => 'https://picsum.photos/seed/event4/600/400',
                'harga_stand'    => 450000,
                'status'         => 'selesai',
            ],
            [
                'nama'           => 'Pasar Malam Tahun Baru',
                'deskripsi'      => 'Pasar malam meriah dengan berbagai tenant makanan dan minuman khas Medokan Ayu.',
                'lokasi'         => 'Taman Medokan Ayu',
                'alamat'         => 'Taman Medokan Ayu, Rungkut, Surabaya',
                'tanggal_mulai'  => '2025-01-01',
                'tanggal_selesai'=> '2025-01-05',
                'penyelenggara'  => 'Karang Taruna Medokan Ayu',
                'poster'         => 'https://picsum.photos/seed/event3/600/400',
                'harga_stand'    => 400000,
                'status'         => 'selesai',
            ],
            [
                'nama'           => 'Expo UMKM Medokan Ayu',
                'deskripsi'      => 'Pameran produk-produk unggulan UMKM Medokan Ayu untuk meningkatkan pemasaran.',
                'lokasi'         => 'Gedung Serbaguna Medokan Ayu',
                'alamat'         => 'Gedung Serbaguna Medokan Ayu, Surabaya',
                'tanggal_mulai'  => '2025-04-20',
                'tanggal_selesai'=> '2025-04-22',
                'penyelenggara'  => 'Pemerintah Kota Surabaya',
                'poster'         => 'https://picsum.photos/seed/event2/600/400',
                'harga_stand'    => 550000,
                'status'         => 'akan_datang',
            ],
            [
                'nama'           => 'Workshop Digital Marketing untuk UMKM',
                'deskripsi'      => 'Pelatihan digital marketing untuk meningkatkan penjualan online pelaku UMKM.',
                'lokasi'         => 'Gedung Serbaguna Medokan Ayu',
                'alamat'         => 'Jl. Medokan Ayu No. 1, Rungkut, Surabaya',
                'tanggal_mulai'  => '2025-05-25',
                'tanggal_selesai'=> '2025-05-25',
                'penyelenggara'  => 'Dinas UMKM Surabaya',
                'poster'         => 'https://picsum.photos/seed/event5/600/400',
                'harga_stand'    => 0,
                'status'         => 'akan_datang',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
