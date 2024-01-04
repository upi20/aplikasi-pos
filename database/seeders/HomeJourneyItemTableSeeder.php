<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeJourneyItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_journey_item')->delete();
        
        \DB::table('home_journey_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'journey_id' => 1,
                'urutan' => 1,
                'nama' => 'Simpel. Fresh Start.',
                'created_at' => '2023-11-23 17:21:26',
                'updated_at' => '2023-11-23 17:21:26',
            ),
            1 => 
            array (
                'id' => 2,
                'journey_id' => 1,
                'urutan' => 2,
                'nama' => 'began its journey with EO, Advertising, FMS Service',
                'created_at' => '2023-11-23 17:21:36',
                'updated_at' => '2023-11-23 17:21:36',
            ),
            2 => 
            array (
                'id' => 3,
                'journey_id' => 2,
                'urutan' => 1,
                'nama' => 'Simpel New Products',
                'created_at' => '2023-11-23 17:22:16',
                'updated_at' => '2023-11-23 17:22:16',
            ),
            3 => 
            array (
                'id' => 4,
                'journey_id' => 2,
                'urutan' => 2,
            'nama' => 'Simpel Manpower expanded its services with recruitment and payroll Simpel Solutions expanded its services with Customer Experience Management (CXM)',
                'created_at' => '2023-11-23 17:22:26',
                'updated_at' => '2023-11-23 17:22:26',
            ),
        ));
        
        
    }
}