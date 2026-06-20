<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AppUserSeeder::class,
            ClientSeeder::class,
            ContractSeeder::class,
            DriverSeeder::class,
            MaintenanceTypeSeeder::class,
            ArmadaSeeder::class,
            Fslg0001Seeder::class,
            Fslg0002Seeder::class,
            Fslg0003Seeder::class,
            Fslg0004Seeder::class,
            Fslg0005Seeder::class,
            Ffslg0006Seeder::class,
            Fslg0007Seeder::class,
            Fslg0008Seeder::class,
            Trwb0009Seeder::class,
            Fslg0010Seeder::class,
        ]);
    }
}
