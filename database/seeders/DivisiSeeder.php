<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DivisiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Seeder for Divisi
        $divisis = [
            [
                'divname' => 'Engineering',
                'divcode' => 'ENG'
            ],
            [
                'divname' => 'Finance Accounting',
                'divcode' => 'FAC'
            ],
            [
                'divname' => 'Gudang',
                'divcode' => 'WRH'
            ],
            [
                'divname' => 'HRGA',
                'divcode' => 'HRG'
            ],
            [
                'divname' => 'Keamanan',
                'divcode' => 'SCR'
            ],
            [
                'divname' => 'Kebersihan',
                'divcode' => 'CLS'
            ],
            [
                'divname' => 'Sales & Marketing',
                'divcode' => 'MKT'
            ],
            [
                'divname' => 'Pengiriman',
                'divcode' => 'DEL'
            ],
            [
                'divname' => 'Produksi',
                'divcode' => 'PRO'
            ],
            [
                'divname' => 'Purchasing',
                'divcode' => 'PCH'
            ],
            [
                'divname' => 'PRT',
                'divcode' => 'PRT'
            ]
            ];
            \DB::table('divisis')->insert($divisis);
    }
}
