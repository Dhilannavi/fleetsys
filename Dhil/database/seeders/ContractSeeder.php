<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrInsert agar bisa dijalankan ulang tanpa error duplicate
        DB::table('contracts')->updateOrInsert(
            ['contract_number' => 'CONT-2025-001'],
            [
                'start_time' => '2025-01-01',
                'end_time' => '2025-06-30',
                'client_id' => 1, // Dunlop
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('contracts')->updateOrInsert(
            ['contract_number' => 'CONT-2025-002'],
            [
                'start_time' => '2025-01-01',
                'end_time' => '2025-06-30',
                'client_id' => 2, // Bridgestone
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('contracts')->updateOrInsert(
            ['contract_number' => 'CONT-2025-003'],
            [
                'start_time' => '2025-01-01',
                'end_time' => '2025-06-30',
                'client_id' => 3, // Asus
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('contracts')->updateOrInsert(
            ['contract_number' => 'CONT-2025-004'],
            [
                'start_time' => '2025-01-01',
                'end_time' => '2025-06-30',
                'client_id' => 4, // Kratingdaeng
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
