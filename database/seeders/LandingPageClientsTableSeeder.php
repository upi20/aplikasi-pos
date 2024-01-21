<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageClientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_clients')->delete();
        
        \DB::table('landing_page_clients')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'title' => 'Djarum',
                'slug' => 'djarum',
                'foto' => 'djarum20240121150255.png',
                'created_at' => '2024-01-21 15:02:55',
                'updated_at' => '2024-01-21 15:02:55',
            ),
        ));
        
        
    }
}