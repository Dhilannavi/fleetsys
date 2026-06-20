<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArmadaSeeder extends Seeder
{
    public function run(): void
    {
        $armadas = [
            [
                'fleet_number' => 'FSLG-0001',
                'nomor_polisi' => 'B 9400 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG8JS1A BGJ (4X2)',
                'tahun' => 2019,
                'no_mesin' => 'JO8EUGJ73643',
                'no_rangka' => 'MJEFG8JS1KJB12167',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0002',
                'nomor_polisi' => 'B 9402 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG8JS1A BGJ (4X2)',
                'tahun' => 2019,
                'no_mesin' => 'JO8EUGJ73668',
                'no_rangka' => 'MJEFG8JS1KJB12168',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0003',
                'nomor_polisi' => 'B 9702 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/RANGER-FG 235 JS',
                'tahun' => 2019,
                'no_mesin' => 'J08EUGJ75557',
                'no_rangka' => 'MJEFG8JS1KJB12322',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0004',
                'nomor_polisi' => 'B 9703 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/RANGER-FG 235 JS',
                'tahun' => 2019,
                'no_mesin' => 'J08EUGJ75556',
                'no_rangka' => 'MJEFG8JS1KJB12321',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0005',
                'nomor_polisi' => 'B 9705 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/RANGER-FG 235 JS',
                'tahun' => 2019,
                'no_mesin' => 'J08EUGJ76273',
                'no_rangka' => 'MJEFG8JS1KJB12406',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FFSLG-0006',
                'nomor_polisi' => 'B 9239 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG8JS1A-BGJ',
                'tahun' => 2019,
                'no_mesin' => 'JO8EUGJ68751',
                'no_rangka' => 'MJEFG8J51KJB11988',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0007',
                'nomor_polisi' => 'B 9991 KXS',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG8JS1A-BGJ (4X2)',
                'tahun' => 2018,
                'no_mesin' => 'J08EUGJ6682',
                'no_rangka' => 'MJEFG8JS1JJB11823',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0008',
                'nomor_polisi' => 'B 9246 KXT',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG8JS1A-BGJ (4X2)',
                'tahun' => 2019,
                'no_mesin' => 'JO8EUGJ68448',
                'no_rangka' => 'MJEFG8JS1KJB11957',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'TRWB-0009',
                'nomor_polisi' => 'B 9601 KEU',
                'tipe_kendaraan' => 'TRONTON WB',
                'merk_kendaraan' => 'HINO/TRO',
                'tahun' => 2019,
                'no_mesin' => 'J08EUGJ72958',
                'no_rangka' => 'MJEFL8JW1KJB22318',
                'status_armada' => 'aktif',
            ],
            [
                'fleet_number' => 'FSLG-0010',
                'nomor_polisi' => 'B 9237 KYY',
                'tipe_kendaraan' => 'FUSO LONG',
                'merk_kendaraan' => 'HINO/FG 235 JS',
                'tahun' => 2019,
                'no_mesin' => 'J08EUGJ76570',
                'no_rangka' => 'MJEFG8JS1KJB12477',
                'status_armada' => 'aktif',
            ],
        ];

        foreach ($armadas as $armada) {
            DB::table('armadas')->updateOrInsert(
                ['fleet_number' => $armada['fleet_number']],
                [
                    'nomor_polisi' => $armada['nomor_polisi'],
                    'tipe_kendaraan' => $armada['tipe_kendaraan'],
                    'merk_kendaraan' => $armada['merk_kendaraan'],
                    'tahun' => $armada['tahun'],
                    'no_mesin' => $armada['no_mesin'],
                    'no_rangka' => $armada['no_rangka'],
                    'status_armada' => $armada['status_armada'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
