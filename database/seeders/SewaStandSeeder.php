<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\SewaStand;
use App\Models\Stand;
use App\Models\User;
use Illuminate\Database\Seeder;

class SewaStandSeeder extends Seeder
{
    public function run(): void
    {
        // Sesuai dummyRiwayatSewaStand
        // [pedagang => nama_toko, stand => nomor, acara => nama event, tanggal, jumlah, status]

        $riwayat = [
            // Event 1
            ['toko' => 'Toko Bu Sari',   'stand' => 'A-01', 'event' => 'Bazar Ramadan Medokan Ayu 2024',  'tanggal' => '2024-02-10', 'jumlah' => 500000, 'status' => 'lunas'],
            ['toko' => 'Rajut Cantik',   'stand' => 'A-02', 'event' => 'Bazar Ramadan Medokan Ayu 2024',  'tanggal' => '2024-02-11', 'jumlah' => 500000, 'status' => 'lunas'],
            ['toko' => 'Kue Nyoklat',    'stand' => 'A-05', 'event' => 'Bazar Ramadan Medokan Ayu 2024',  'tanggal' => '2024-02-12', 'jumlah' => 500000, 'status' => 'lunas'],
            ['toko' => 'Brownies Mantul','stand' => 'A-07', 'event' => 'Bazar Ramadan Medokan Ayu 2024',  'tanggal' => '2024-02-13', 'jumlah' => 500000, 'status' => 'lunas'],
            
            // Event 2 (Festival Kuliner)
            ['toko' => 'Tenun Jaya',     'stand' => 'B-01', 'event' => 'Festival Kuliner Nusantara',       'tanggal' => '2024-10-01', 'jumlah' => 450000, 'status' => 'menunggu_konfirmasi'],
            ['toko' => 'Kopi Sehat',     'stand' => 'B-03', 'event' => 'Festival Kuliner Nusantara',       'tanggal' => '2024-10-02', 'jumlah' => 450000, 'status' => 'menunggu_konfirmasi'],
            ['toko' => 'Toko Bu Sari',   'stand' => 'B-06', 'event' => 'Festival Kuliner Nusantara',       'tanggal' => '2024-10-03', 'jumlah' => 450000, 'status' => 'lunas'],
            ['toko' => 'Rajut Cantik',   'stand' => 'B-09', 'event' => 'Festival Kuliner Nusantara',       'tanggal' => '2024-10-04', 'jumlah' => 450000, 'status' => 'lunas'],
            
            // Event 4 (Expo UMKM)
            ['toko' => 'Kue Nyoklat',    'stand' => 'D-01', 'event' => 'Expo UMKM Medokan Ayu',           'tanggal' => '2025-03-01', 'jumlah' => 550000, 'status' => 'lunas'],
            ['toko' => 'Brownies Mantul','stand' => 'D-04', 'event' => 'Expo UMKM Medokan Ayu',           'tanggal' => '2025-03-02', 'jumlah' => 550000, 'status' => 'lunas'],
        ];

        foreach ($riwayat as $r) {
            $user  = User::where('nama_toko', $r['toko'])->first();
            $event = Event::where('nama', $r['event'])->first();
            if (!$user || !$event) continue;
            $stand = Stand::where('event_id', $event->id)->where('nomor', $r['stand'])->first();
            if (!$stand) continue;

            SewaStand::create([
                'user_id'           => $user->id,
                'stand_id'          => $stand->id,
                'event_id'          => $event->id,
                'tanggal_pesan'     => $r['tanggal'],
                'jumlah_bayar'      => $r['jumlah'],
                'status_pembayaran' => $r['status'],
            ]);
        }
    }
}
