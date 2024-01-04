<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class VersioningTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('versioning')->delete();
        
        \DB::table('versioning')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'Minimum viable product',
                'waktu' => '2023-11-23 10:47:00',
                'deskripsi' => '<p>Minimum viable product</p>',
                'kode' => 'v0.1.1',
                'major' => 0,
                'minor' => 1,
                'patch' => 1,
                'oprional' => NULL,
                'created_at' => '2023-11-23 10:47:51',
                'updated_at' => '2023-11-23 10:47:51',
            ),
        ));
        
        
    }
}