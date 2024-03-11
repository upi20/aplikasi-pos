<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_services')->delete();
        
        \DB::table('landing_page_services')->insert(array (
            0 => 
            array (
                'id' => '1',
                'urutan' => '1',
                'title' => 'Live Concert',
                'description' => 'We bring you the live concert creative concept and execution that also can bring new experience for your targeted audience.',
                'created_at' => '2024-01-23 23:32:16',
                'updated_at' => '2024-01-23 23:32:16',
            ),
            1 => 
            array (
                'id' => '2',
                'urutan' => '2',
                'title' => 'Exhibition',
                'description' => 'We create a unique public display, regarding to your objectives.',
                'created_at' => '2024-01-23 23:32:30',
                'updated_at' => '2024-01-23 23:32:30',
            ),
            2 => 
            array (
                'id' => '3',
                'urutan' => '3',
                'title' => 'Gathering',
                'description' => 'We bring the creative gathering concept and take a deep look about your company value to make it fit with the gathering activity.',
                'created_at' => '2024-01-23 23:32:43',
                'updated_at' => '2024-01-23 23:32:43',
            ),
            3 => 
            array (
                'id' => '4',
                'urutan' => '4',
                'title' => 'Manpower Services',
                'description' => 'We provide you the best team to handle your event.',
                'created_at' => '2024-01-23 23:32:57',
                'updated_at' => '2024-01-23 23:32:57',
            ),
        ));
        
        
    }
}