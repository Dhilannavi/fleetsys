<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        $maintenances = [
            // Armada 1
            ['id' => 1,  'armada_id' => 1, 'maintenance_type_id' => 1, 'odometer' => 10000, 'biaya_maintenance' => 500000,  'maintenance_date' => '2025-10-05'],
            ['id' => 2,  'armada_id' => 1, 'maintenance_type_id' => 2, 'odometer' => 15000, 'biaya_maintenance' => 300000,  'maintenance_date' => '2025-11-10'],
            ['id' => 3,  'armada_id' => 1, 'maintenance_type_id' => 3, 'odometer' => 20000, 'biaya_maintenance' => 1200000, 'maintenance_date' => '2025-12-15'],
            // Armada 2
            ['id' => 4,  'armada_id' => 2, 'maintenance_type_id' => 2, 'odometer' => 12000, 'biaya_maintenance' => 350000,  'maintenance_date' => '2025-10-08'],
            ['id' => 5,  'armada_id' => 2, 'maintenance_type_id' => 4, 'odometer' => 18000, 'biaya_maintenance' => 2100000, 'maintenance_date' => '2025-11-12'],
            ['id' => 6,  'armada_id' => 2, 'maintenance_type_id' => 1, 'odometer' => 22000, 'biaya_maintenance' => 550000,  'maintenance_date' => '2025-12-18'],
            // Armada 3
            ['id' => 7,  'armada_id' => 3, 'maintenance_type_id' => 3, 'odometer' => 8000,  'biaya_maintenance' => 1300000, 'maintenance_date' => '2025-10-12'],
            ['id' => 8,  'armada_id' => 3, 'maintenance_type_id' => 5, 'odometer' => 14000, 'biaya_maintenance' => 800000,  'maintenance_date' => '2025-11-15'],
            ['id' => 9,  'armada_id' => 3, 'maintenance_type_id' => 2, 'odometer' => 19000, 'biaya_maintenance' => 320000,  'maintenance_date' => '2025-12-20'],
            // Armada 4
            ['id' => 10, 'armada_id' => 4, 'maintenance_type_id' => 4, 'odometer' => 5000,  'biaya_maintenance' => 1800000, 'maintenance_date' => '2025-10-15'],
            ['id' => 11, 'armada_id' => 4, 'maintenance_type_id' => 1, 'odometer' => 11000, 'biaya_maintenance' => 480000,  'maintenance_date' => '2025-11-18'],
            ['id' => 12, 'armada_id' => 4, 'maintenance_type_id' => 3, 'odometer' => 17000, 'biaya_maintenance' => 1150000, 'maintenance_date' => '2025-12-22'],
            // Armada 5
            ['id' => 13, 'armada_id' => 5, 'maintenance_type_id' => 2, 'odometer' => 9000,  'biaya_maintenance' => 280000,  'maintenance_date' => '2025-10-18'],
            ['id' => 14, 'armada_id' => 5, 'maintenance_type_id' => 5, 'odometer' => 16000, 'biaya_maintenance' => 750000,  'maintenance_date' => '2025-11-22'],
            ['id' => 15, 'armada_id' => 5, 'maintenance_type_id' => 4, 'odometer' => 21000, 'biaya_maintenance' => 1950000, 'maintenance_date' => '2025-12-24'],
            // Armada 6
            ['id' => 16, 'armada_id' => 6, 'maintenance_type_id' => 1, 'odometer' => 7000,  'biaya_maintenance' => 520000,  'maintenance_date' => '2025-10-22'],
            ['id' => 17, 'armada_id' => 6, 'maintenance_type_id' => 3, 'odometer' => 13000, 'biaya_maintenance' => 1250000, 'maintenance_date' => '2025-11-25'],
            ['id' => 18, 'armada_id' => 6, 'maintenance_type_id' => 2, 'odometer' => 18000, 'biaya_maintenance' => 310000,  'maintenance_date' => '2025-12-28'],
            // Armada 7
            ['id' => 19, 'armada_id' => 7, 'maintenance_type_id' => 5, 'odometer' => 6000,  'biaya_maintenance' => 820000,  'maintenance_date' => '2025-10-25'],
            ['id' => 20, 'armada_id' => 7, 'maintenance_type_id' => 4, 'odometer' => 12000, 'biaya_maintenance' => 2050000, 'maintenance_date' => '2025-11-28'],
            ['id' => 21, 'armada_id' => 7, 'maintenance_type_id' => 1, 'odometer' => 17000, 'biaya_maintenance' => 490000,  'maintenance_date' => '2025-12-30'],
            // Armada 8
            ['id' => 22, 'armada_id' => 8, 'maintenance_type_id' => 3, 'odometer' => 11000, 'biaya_maintenance' => 1350000, 'maintenance_date' => '2025-10-28'],
            ['id' => 23, 'armada_id' => 8, 'maintenance_type_id' => 2, 'odometer' => 15000, 'biaya_maintenance' => 290000,  'maintenance_date' => '2025-11-30'],
            ['id' => 24, 'armada_id' => 8, 'maintenance_type_id' => 5, 'odometer' => 20000, 'biaya_maintenance' => 780000,  'maintenance_date' => '2025-12-31'],
            // Armada 9
            ['id' => 25, 'armada_id' => 9, 'maintenance_type_id' => 4, 'odometer' => 8000,  'biaya_maintenance' => 1900000, 'maintenance_date' => '2025-10-30'],
            ['id' => 26, 'armada_id' => 9, 'maintenance_type_id' => 1, 'odometer' => 14000, 'biaya_maintenance' => 510000,  'maintenance_date' => '2025-11-05'],
            ['id' => 27, 'armada_id' => 9, 'maintenance_type_id' => 3, 'odometer' => 19000, 'biaya_maintenance' => 1100000, 'maintenance_date' => '2025-12-08'],
            // Armada 10
            ['id' => 28, 'armada_id' => 10, 'maintenance_type_id' => 2, 'odometer' => 10000, 'biaya_maintenance' => 340000,  'maintenance_date' => '2025-11-02'],
            ['id' => 29, 'armada_id' => 10, 'maintenance_type_id' => 5, 'odometer' => 16000, 'biaya_maintenance' => 830000,  'maintenance_date' => '2025-11-20'],
            ['id' => 30, 'armada_id' => 10, 'maintenance_type_id' => 4, 'odometer' => 22000, 'biaya_maintenance' => 2100000, 'maintenance_date' => '2025-12-25'],
        ];

        foreach ($maintenances as $record) {
            $record['created_at'] = now();
            $record['updated_at'] = now();
            DB::table('maintenances')->insert($record);
        }
    }
}
