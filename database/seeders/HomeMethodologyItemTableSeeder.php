<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeMethodologyItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_methodology_item')->delete();
        
        \DB::table('home_methodology_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'methodology_id' => 1,
                'urutan' => 0,
                'nama' => 'Name, Gender, DOB,Domicile, Phone',
                'created_at' => '2023-11-27 04:30:16',
                'updated_at' => '2023-11-27 04:30:16',
            ),
            1 => 
            array (
                'id' => 2,
                'methodology_id' => 1,
                'urutan' => 1,
                'nama' => 'KTP, Selfie, and  Selfie with KTP',
                'created_at' => '2023-11-27 04:30:16',
                'updated_at' => '2023-11-27 04:30:16',
            ),
            2 => 
            array (
                'id' => 3,
                'methodology_id' => 1,
                'urutan' => 2,
                'nama' => 'NPWP, Bank Name',
                'created_at' => '2023-11-27 04:30:16',
                'updated_at' => '2023-11-27 04:30:16',
            ),
            3 => 
            array (
                'id' => 4,
                'methodology_id' => 2,
                'urutan' => 0,
                'nama' => 'Background Check',
                'created_at' => '2023-11-27 04:31:08',
                'updated_at' => '2023-11-27 04:31:08',
            ),
            4 => 
            array (
                'id' => 5,
                'methodology_id' => 2,
                'urutan' => 1,
                'nama' => 'Job Knowledge',
                'created_at' => '2023-11-27 04:31:08',
                'updated_at' => '2023-11-27 04:31:08',
            ),
            5 => 
            array (
                'id' => 6,
                'methodology_id' => 2,
                'urutan' => 2,
                'nama' => 'Work Relevency',
                'created_at' => '2023-11-27 04:31:08',
                'updated_at' => '2023-11-27 04:31:08',
            ),
            6 => 
            array (
                'id' => 7,
                'methodology_id' => 3,
                'urutan' => 0,
                'nama' => 'Aptitude Test',
                'created_at' => '2023-11-27 04:31:28',
                'updated_at' => '2023-11-27 04:31:28',
            ),
            7 => 
            array (
                'id' => 8,
                'methodology_id' => 3,
                'urutan' => 1,
                'nama' => 'Job Knowedge',
                'created_at' => '2023-11-27 04:31:28',
                'updated_at' => '2023-11-27 04:31:28',
            ),
        ));
        
        
    }
}