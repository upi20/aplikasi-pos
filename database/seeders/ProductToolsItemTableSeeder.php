<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductToolsItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_tools_item')->delete();
        
        \DB::table('product_tools_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'tools_id' => 1,
                'urutan' => 0,
                'nama' => 'Typing Test',
                'created_at' => '2023-11-27 04:35:01',
                'updated_at' => '2023-11-27 04:35:01',
            ),
            1 => 
            array (
                'id' => 2,
                'tools_id' => 1,
                'urutan' => 1,
                'nama' => 'Case Study/ Hard',
                'created_at' => '2023-11-27 04:35:01',
                'updated_at' => '2023-11-27 04:35:01',
            ),
            2 => 
            array (
                'id' => 3,
                'tools_id' => 2,
                'urutan' => 0,
                'nama' => 'A datebase of workers’ informations and experiences',
                'created_at' => '2023-11-27 04:35:35',
                'updated_at' => '2023-11-27 04:35:35',
            ),
            3 => 
            array (
                'id' => 4,
                'tools_id' => 2,
                'urutan' => 1,
                'nama' => 'Online screening process',
                'created_at' => '2023-11-27 04:35:35',
                'updated_at' => '2023-11-27 04:35:35',
            ),
            4 => 
            array (
                'id' => 5,
                'tools_id' => 2,
                'urutan' => 2,
                'nama' => 'Automated screening, 3x faster than manual work',
                'created_at' => '2023-11-27 04:35:35',
                'updated_at' => '2023-11-27 04:35:35',
            ),
        ));
        
        
    }
}