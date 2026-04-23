<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SuratSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Seeder for Surat
        $surats = [
            [
                'user_id' => '1',
                'divisi_id' => '1',
                'kode_surat' => 'INT/CPS/101/MKT/004/07/02/22/0001',
                'urutan' => 1,
                'title' => 'PKWT Dimas',
                'slug' => 'INT-CPS-101-MKT-004-07-02-22-0001',
                'filepdf' => 'pkwt_dimas.pdf',
                'filename' => 'pkwt_dimas.txt',
                'jenissurat_id' => 1,
                'status' => 'open',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'user_id' => '1',
                'divisi_id' => '2',
                'kode_surat' => 'INT/CPS/101/FCC/004/07/02/22/0001',
                'urutan' => 2,
                'slug' => 'INT-CPS-101-FCC-004-07-02-22-0001',
                'title' => 'Surat Ijin Dimas',
                'filepdf' => 'ijin_dimas.pdf',
                'filename' => 'ijin_dimas.txt',
                'jenissurat_id' => 2,
                'status' => 'waiting approval',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'user_id' => '2',
                'divisi_id' => '3',
                'kode_surat' => 'INT/CPS/101/HRG/004/07/02/22/0001',
                'urutan' => 3,
                'slug' => 'INT-CPS-101-HRG-004-07-02-22-0001',
                'title' => 'PKWT Toni',
                'filepdf' => 'pkwt_Toni.pdf',
                'filename' => 'pkwt_Toni.txt',
                'jenissurat_id' => 2,
                'status' => 'canceled',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ],
            [
                'user_id' => '3',
                'divisi_id' => '1',
                'kode_surat' => 'INT/CPS/101/IT/004/07/02/22/0001',
                'urutan' => 4,
                'slug' => 'INT-CPS-101-IT-004-07-02-22-0001',
                'title' => 'PKWT Kiki',
                'filepdf' => 'pkwt_Kiki.pdf',
                'filename' => 'pkwt_Kiki.txt',
                'jenissurat_id' => 3,
                'status' => 'approved',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ],
        ];
        \DB::table('surats')->insert($surats);
    }
}
