<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            EventSeeder::class,
            StandSeeder::class,
            SewaStandSeeder::class,
            PinjamanSeeder::class,
            ProdukSeeder::class,
        ]);
    }
}
