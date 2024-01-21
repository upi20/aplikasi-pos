<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageClientProjectTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_client_project')->delete();
        
        \DB::table('landing_page_client_project')->insert(array (
            0 => 
            array (
                'id' => 1,
                'client_id' => 1,
                'urutan' => 1,
                'title' => 'Testimonial',
                'slug' => 'djarum-testimonial',
                'foto' => 'djarum-testimonial20240121150308.png',
                'created_at' => '2024-01-21 15:03:08',
                'updated_at' => '2024-01-21 15:03:08',
            ),
        ));
        
        
    }
}