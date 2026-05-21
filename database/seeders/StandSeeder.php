<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Stand;
use Illuminate\Database\Seeder;

class StandSeeder extends Seeder
{
    public function run(): void
    {
        // Event 1: Bazar Ramadan Medokan Ayu 2024 (id=1)
        $event1 = Event::where('nama', 'Bazar Ramadan Medokan Ayu 2024')->first();
        $stands1 = [
            ['nomor' => 'A-01', 'status' => 'terisi'],
            ['nomor' => 'A-02', 'status' => 'terisi'],
            ['nomor' => 'A-03', 'status' => 'kosong'],
            ['nomor' => 'A-04', 'status' => 'dipesan'],
            ['nomor' => 'A-05', 'status' => 'terisi'],
            ['nomor' => 'A-06', 'status' => 'kosong'],
            ['nomor' => 'A-07', 'status' => 'terisi'],
            ['nomor' => 'A-08', 'status' => 'kosong'],
        ];
        foreach ($stands1 as $s) {
            Stand::create(['event_id' => $event1->id, 'nomor' => $s['nomor'], 'status' => $s['status'], 'harga' => $event1->harga_stand]);
        }

        // Event 2: Festival Kuliner Nusantara (id=2)
        $event2 = Event::where('nama', 'Festival Kuliner Nusantara')->first();
        $stands2 = [
            ['nomor' => 'B-01', 'status' => 'dipesan'], // Match SewaStandSeeder (Kue Nyoklat - menunggu_konfirmasi)
            ['nomor' => 'B-02', 'status' => 'kosong'],
            ['nomor' => 'B-03', 'status' => 'dipesan'], // Match SewaStandSeeder (Brownies Mantul - menunggu_konfirmasi)
            ['nomor' => 'B-04', 'status' => 'kosong'],
            ['nomor' => 'B-05', 'status' => 'kosong'],
            ['nomor' => 'B-06', 'status' => 'terisi'],
            ['nomor' => 'B-07', 'status' => 'kosong'],
            ['nomor' => 'B-08', 'status' => 'kosong'],
            ['nomor' => 'B-09', 'status' => 'terisi'],
            ['nomor' => 'B-10', 'status' => 'kosong'],
        ];
        foreach ($stands2 as $s) {
            Stand::create(['event_id' => $event2->id, 'nomor' => $s['nomor'], 'status' => $s['status'], 'harga' => $event2->harga_stand]);
        }

        // Event 3: Pasar Malam Tahun Baru (id=3)
        $event3 = Event::where('nama', 'Pasar Malam Tahun Baru')->first();
        $stands3 = [
            ['nomor' => 'C-01', 'status' => 'terisi'],
            ['nomor' => 'C-02', 'status' => 'terisi'],
            ['nomor' => 'C-03', 'status' => 'kosong'],
            ['nomor' => 'C-04', 'status' => 'kosong'],
            ['nomor' => 'C-05', 'status' => 'terisi'],
            ['nomor' => 'C-06', 'status' => 'dipesan'],
        ];
        foreach ($stands3 as $s) {
            Stand::create(['event_id' => $event3->id, 'nomor' => $s['nomor'], 'status' => $s['status'], 'harga' => $event3->harga_stand]);
        }

        // Event 4: Expo UMKM Medokan Ayu (id=4)
        $event4 = Event::where('nama', 'Expo UMKM Medokan Ayu')->first();
        $stands4 = [
            ['nomor' => 'D-01', 'status' => 'terisi'],
            ['nomor' => 'D-02', 'status' => 'kosong'],
            ['nomor' => 'D-03', 'status' => 'dipesan'],
            ['nomor' => 'D-04', 'status' => 'terisi'],
            ['nomor' => 'D-05', 'status' => 'kosong'],
            ['nomor' => 'D-06', 'status' => 'terisi'],
            ['nomor' => 'D-07', 'status' => 'dipesan'],
            ['nomor' => 'D-08', 'status' => 'kosong'],
            ['nomor' => 'D-09', 'status' => 'terisi'],
            ['nomor' => 'D-10', 'status' => 'kosong'],
            ['nomor' => 'D-11', 'status' => 'terisi'],
            ['nomor' => 'D-12', 'status' => 'kosong'],
        ];
        foreach ($stands4 as $s) {
            Stand::create(['event_id' => $event4->id, 'nomor' => $s['nomor'], 'status' => $s['status'], 'harga' => $event4->harga_stand]);
        }
    }
}
