<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeJourneysTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_journeys')->delete();
        
        \DB::table('home_journeys')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'First',
                'slug' => 'first',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 17:18:52',
                'updated_at' => '2023-11-23 17:18:52',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Second',
                'slug' => 'second',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 17:19:04',
                'updated_at' => '2023-11-23 17:19:04',
            ),
        ));
        
        
    }
}