<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductMethodologiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_methodologies')->delete();
        
        \DB::table('product_methodologies')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Documents  Screening',
                'slug' => 'documents-screening',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:30:16',
                'updated_at' => '2023-11-27 04:30:16',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Internal Interview',
                'slug' => 'internal-interview',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:31:08',
                'updated_at' => '2023-11-27 04:31:08',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Written  Test',
                'slug' => 'written-test',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:31:28',
                'updated_at' => '2023-11-27 04:31:28',
            ),
        ));
        
        
    }
}