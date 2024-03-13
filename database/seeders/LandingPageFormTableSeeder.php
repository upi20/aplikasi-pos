<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageFormTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_form')->delete();
        
        \DB::table('landing_page_form')->insert(array (
            0 => 
            array (
                'id' => '1',
                'name' => 'Dinas Pendidikan',
                'email' => 'iseplutpinur7@gmail.com',
                'phone_number' => '46546',
                'created_at' => '2024-03-12 21:16:12',
                'updated_at' => '2024-03-12 21:16:12',
            ),
            1 => 
            array (
                'id' => '2',
                'name' => 'Test',
                'email' => 'test@mail.com',
                'phone_number' => '085798132505',
                'created_at' => '2024-03-13 05:19:40',
                'updated_at' => '2024-03-13 05:19:40',
            ),
        ));
        
        
    }
}