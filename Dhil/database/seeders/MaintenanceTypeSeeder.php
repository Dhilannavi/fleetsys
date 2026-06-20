<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaintenanceTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('maintenance_types')->insert([
            ['id' => 1, 'maintype_name' => 'Servis Rutin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'maintype_name' => 'Ganti Oli', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'maintype_name' => 'Pergantian Ban', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'maintype_name' => 'Perbaikan Mesin', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'maintype_name' => 'Pergantian Komponen', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
