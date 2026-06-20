<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AppUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('app_users')->insert([
            [
                'id' => 1,
                'username' => 'admin',
                'password' => Hash::make('password'),
                'full_name' => 'Administrator',
                'role_id' => 1, // Admin (dari RolesSeeder)
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'username' => 'staff1',
                'password' => Hash::make('password'),
                'full_name' => 'Budi Santoso',
                'role_id' => 2, // Staff
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'username' => 'staff2',
                'password' => Hash::make('password'),
                'full_name' => 'Siti Aminah',
                'role_id' => 2, // Staff
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
