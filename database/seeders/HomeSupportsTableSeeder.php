<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeSupportsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_supports')->delete();
        
        \DB::table('home_supports')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'CUSTOMER EXP. MANAGEMENT',
                'slug' => 'customer-exp-management',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 09:20:55',
                'updated_at' => '2023-11-23 09:20:55',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'FIELD MARKETING',
                'slug' => 'field-marketing',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 09:21:04',
                'updated_at' => '2023-11-23 09:21:04',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'BACK OFFICE',
                'slug' => 'back-office',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 09:21:13',
                'updated_at' => '2023-11-23 09:21:13',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'LOGISTIC',
                'slug' => 'logistic',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 09:21:22',
                'updated_at' => '2023-11-23 09:21:22',
            ),
        ));
        
        
    }
}