<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSolutionItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_solution_item')->delete();
        
        \DB::table('product_solution_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'solution_id' => 1,
                'urutan' => 1,
                'nama' => 'Retail Audit',
                'created_at' => '2023-11-24 14:10:59',
                'updated_at' => '2023-11-24 14:10:59',
            ),
            1 => 
            array (
                'id' => 2,
                'solution_id' => 1,
                'urutan' => 2,
                'nama' => 'Marchandising',
                'created_at' => '2023-11-24 14:11:06',
                'updated_at' => '2023-11-24 14:11:06',
            ),
            2 => 
            array (
                'id' => 3,
                'solution_id' => 2,
                'urutan' => 1,
                'nama' => 'Intensive Research Studies',
                'created_at' => '2023-11-24 14:11:34',
                'updated_at' => '2023-11-24 14:11:34',
            ),
            3 => 
            array (
                'id' => 4,
                'solution_id' => 2,
                'urutan' => 2,
                'nama' => 'Mystery Shopper',
                'created_at' => '2023-11-24 14:11:41',
                'updated_at' => '2023-11-24 14:11:41',
            ),
            4 => 
            array (
                'id' => 5,
                'solution_id' => 2,
                'urutan' => 3,
                'nama' => 'Data Processing',
                'created_at' => '2023-11-24 14:11:48',
                'updated_at' => '2023-11-24 14:11:48',
            ),
            5 => 
            array (
                'id' => 6,
                'solution_id' => 2,
                'urutan' => 4,
                'nama' => 'Online Survey Managements',
                'created_at' => '2023-11-24 14:11:55',
                'updated_at' => '2023-11-24 14:11:55',
            ),
            6 => 
            array (
                'id' => 7,
                'solution_id' => 3,
                'urutan' => 1,
                'nama' => 'Contact Center Services',
                'created_at' => '2023-11-24 14:12:25',
                'updated_at' => '2023-11-24 14:12:25',
            ),
            7 => 
            array (
                'id' => 8,
                'solution_id' => 3,
                'urutan' => 2,
                'nama' => 'Back Office Service',
                'created_at' => '2023-11-24 14:12:30',
                'updated_at' => '2023-11-24 14:12:30',
            ),
            8 => 
            array (
                'id' => 14,
                'solution_id' => 4,
                'urutan' => 0,
                'nama' => 'Brand Activation',
                'created_at' => '2023-12-04 16:29:16',
                'updated_at' => '2023-12-04 16:29:16',
            ),
            9 => 
            array (
                'id' => 15,
                'solution_id' => 4,
                'urutan' => 1,
                'nama' => 'Social Media Engagement',
                'created_at' => '2023-12-04 16:29:16',
                'updated_at' => '2023-12-04 16:29:16',
            ),
            10 => 
            array (
                'id' => 16,
                'solution_id' => 4,
                'urutan' => 2,
                'nama' => 'Advertising Digital',
                'created_at' => '2023-12-04 16:29:16',
                'updated_at' => '2023-12-04 16:29:16',
            ),
            11 => 
            array (
                'id' => 17,
                'solution_id' => 4,
                'urutan' => 3,
                'nama' => 'EO',
                'created_at' => '2023-12-04 16:29:16',
                'updated_at' => '2023-12-04 16:29:16',
            ),
            12 => 
            array (
                'id' => 18,
                'solution_id' => 4,
                'urutan' => 4,
                'nama' => 'Influencers',
                'created_at' => '2023-12-04 16:29:16',
                'updated_at' => '2023-12-04 16:29:16',
            ),
        ));
        
        
    }
}