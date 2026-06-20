<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('drivers')->insert([
            [
                'id' => 1,
                'driver_name' => 'Ahmad Supriyadi',
                'nomor_penduduk' => '3171010101010001',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta Pusat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'driver_name' => 'Budi Santoso',
                'nomor_penduduk' => '3171010101010002',
                'alamat' => 'Jl. Sudirman No. 25, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'driver_name' => 'Cecep Hermawan',
                'nomor_penduduk' => '3171010101010003',
                'alamat' => 'Jl. Gatot Subroto No. 45, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'driver_name' => 'Dedi Kurniawan',
                'nomor_penduduk' => '3171010101010004',
                'alamat' => 'Jl. Thamrin No. 12, Jakarta Pusat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'driver_name' => 'Eko Prasetyo',
                'nomor_penduduk' => '3171010101010005',
                'alamat' => 'Jl. Pemuda No. 8, Jakarta Timur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'driver_name' => 'Fajar Nugroho',
                'nomor_penduduk' => '3171010101010006',
                'alamat' => 'Jl. Kalimalang No. 21, Jakarta Timur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'driver_name' => 'Gilang Ramadhan',
                'nomor_penduduk' => '3171010101010007',
                'alamat' => 'Jl. Pasar Minggu No. 3, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'driver_name' => 'Hendro Wijaya',
                'nomor_penduduk' => '3171010101010008',
                'alamat' => 'Jl. Fatmawati No. 77, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'driver_name' => 'Irfan Hakim',
                'nomor_penduduk' => '3171010101010009',
                'alamat' => 'Jl. Ciputat Raya No. 15, Jakarta Selatan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'driver_name' => 'Joko Susilo',
                'nomor_penduduk' => '3171010101010010',
                'alamat' => 'Jl. Kebon Jeruk No. 5, Jakarta Barat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
