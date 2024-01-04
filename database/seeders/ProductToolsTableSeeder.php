<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductToolsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_tools')->delete();
        
        \DB::table('product_tools')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Technical Test',
                'slug' => 'technical-test',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:35:01',
                'updated_at' => '2023-11-27 04:35:01',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Database',
                'slug' => 'database',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:35:35',
                'updated_at' => '2023-11-27 04:35:35',
            ),
        ));
        
        
    }
}