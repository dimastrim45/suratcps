<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jenis = [
            [
                'jenis' => 'SK',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SU',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPm',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPp',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SM',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPn',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'ST',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'Sket',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SR',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SB',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPPD',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SRT',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'PK',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'Speng',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SP',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SI',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPG',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'AL',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SMt',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SPH',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'KW',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPHK',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'SPD',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'SPb',
                'sifat' => 'EXT'
            ],
            [
                'jenis' => 'K4',
                'sifat' => 'INT'
            ],
            [
                'jenis' => 'FPD',
                'sifat' => 'INT'
            ]
            ];
            \DB::table('jenis_surats')->insert($jenis);
    }
}
