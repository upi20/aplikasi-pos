<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductAvailableForsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_available_fors')->delete();
        
        \DB::table('product_available_fors')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'STAFFING',
                'slug' => 'staffing',
                'deskripsi' => 'End-to-end workforce management services by Simpel',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:44:26',
                'updated_at' => '2023-11-27 04:44:26',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'PKWT WORKERS',
                'slug' => 'pkwt-workers',
                'deskripsi' => 'All workers with PKWT contract',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:44:35',
                'updated_at' => '2023-11-27 04:44:35',
            ),
        ));
        
        
    }
}