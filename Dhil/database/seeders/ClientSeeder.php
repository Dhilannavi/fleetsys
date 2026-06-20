<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clients')->insert([
            [
                'id' => 1,
                'client_name' => 'Dunlop',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'client_name' => 'Bridgestone',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'client_name' => 'Asus',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'client_name' => 'Kratingdaeng',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
