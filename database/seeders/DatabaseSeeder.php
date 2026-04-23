<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $sam = [
            [
                'divisi_id' => 1,
                'name' => 'sam',
                'username' => 'sam',
                'email' => 'sam@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('SammartinCPS123#'), // password
                'isadmin' => true,
                'ismgr' => false,
                'ismgmt' => false
            ],
            [
                'divisi_id' => 1,
                'name' => 'toni',
                'username' => 'toni',
                'email' => 'toni@gmail.com',
                'email_verified_at' => now(),
                'password' => Hash::make('Toni123#'), // password
                'isadmin' => false,
                'ismgr' => true,
                'ismgmt' => false
            ]
        ];
        \DB::table('users')->insert($sam);

        $this->call([
            DivisiSeeder::class,
            // SuratSeeder::class,
            JenisSuratSeeder::class
        ]);
    }
}
