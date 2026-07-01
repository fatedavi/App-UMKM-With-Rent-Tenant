<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'           => 'Admin Kelurahan',
            'email'          => 'admin@medokanayu.id',
            'password'       => Hash::make('admin123'),
            'role'           => 'admin',
            'nama_toko'      => null,
            'telepon'        => '031-12345678',
            'alamat'         => 'Kantor Kelurahan Medokan Ayu, Surabaya',
            'status_akun'    => 'aktif',
            'tanggal_daftar' => '2023-01-01',
        ]);

        // Pedagang (sesuai dummy data)
        $pedagangs = [
            [
                'name'           => 'Budi Santoso',
                'email'          => 'budi.santoso@email.com',
                'nama_toko'      => 'Toko Bu Budi',
                'telepon'        => '0812-3456-7890',
                'alamat'         => 'Jl. Medokan Ayu No. 15',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-01-15',
            ],
            [
                'name'           => 'Sariati',
                'email'          => 'sariati@email.com',
                'nama_toko'      => 'Toko Bu Sari',
                'telepon'        => '0813-4567-8901',
                'alamat'         => 'Jl. Medokan Ayu No. 22',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-02-20',
            ],
            [
                'name'           => 'Dewi Lestari',
                'email'          => 'dewi.lestari@email.com',
                'nama_toko'      => 'Rajut Cantik',
                'telepon'        => '0814-5678-9012',
                'alamat'         => 'Jl. Medokan Ayu No. 8',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-03-05',
            ],
            [
                'name'           => 'Hartatik',
                'email'          => 'hartatik@email.com',
                'nama_toko'      => 'Dapur Mama',
                'telepon'        => '0815-6789-0123',
                'alamat'         => 'Jl. Medokan Ayu No. 31',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-04-10',
            ],
            [
                'name'           => 'Ahmad Fauzi',
                'email'          => 'ahmad.fauzi@email.com',
                'nama_toko'      => 'Green Clean',
                'telepon'        => '0816-7890-1234',
                'alamat'         => 'Jl. Medokan Ayu No. 5',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-05-15',
            ],
            [
                'name'           => 'Sulistyowati',
                'email'          => 'sulistyowati@email.com',
                'nama_toko'      => 'Kue Nyoklat',
                'telepon'        => '0817-8901-2345',
                'alamat'         => 'Jl. Medokan Ayu No. 19',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-06-20',
            ],
            [
                'name'           => 'Ratna Sari',
                'email'          => 'ratna.sari@email.com',
                'nama_toko'      => 'Dapur Organik',
                'telepon'        => '0818-9012-3456',
                'alamat'         => 'Jl. Medokan Ayu No. 27',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-07-25',
            ],
            [
                'name'           => 'Supriyanto',
                'email'          => 'supriyanto@email.com',
                'nama_toko'      => 'Tenun Jaya',
                'telepon'        => '0819-0123-4567',
                'alamat'         => 'Jl. Medokan Ayu No. 12',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-08-01',
            ],
            [
                'name'           => 'Wati Rahayu',
                'email'          => 'wati.rahayu@email.com',
                'nama_toko'      => 'Brownies Mantul',
                'telepon'        => '0820-1234-5678',
                'alamat'         => 'Jl. Medokan Ayu No. 36',
                'status_akun'    => 'aktif',
                'tanggal_daftar' => '2023-09-10',
            ],
            [
                'name'           => 'Eko Prasetyo',
                'email'          => 'eko.prasetyo@email.com',
                'nama_toko'      => 'Go Green Craft',
                'telepon'        => '0821-2345-6789',
                'alamat'         => 'Jl. Medokan Ayu No. 3',
                'status_akun'    => 'menunggu_verifikasi',
                'tanggal_daftar' => '2024-02-28',
            ],
            [
                'name'           => 'Rina Wulandari',
                'email'          => 'rina.wulandari@email.com',
                'nama_toko'      => 'Keripik Mama',
                'telepon'        => '0822-3456-7890',
                'alamat'         => 'Jl. Medokan Ayu No. 42',
                'status_akun'    => 'menunggu_verifikasi',
                'tanggal_daftar' => '2024-03-01',
            ],
        ];

        foreach ($pedagangs as $data) {
            User::create(array_merge($data, [
                'password' => Hash::make('pedagang123'),
                'role'     => 'pedagang',
            ]));
        }
    }
}       
