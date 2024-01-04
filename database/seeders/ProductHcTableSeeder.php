<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductHcTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_hc')->delete();
        
        \DB::table('product_hc')->insert(array (
            0 => 
            array (
                'id' => 2,
                'urutan' => 1,
                'nama' => 'ONBOARDING',
                'deskripsi' => 'A dedicated team to conduct workers onboarding process and provide all the necessery information before the deployment :',
                'slug' => 'onboarding',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:19:53',
                'updated_at' => '2023-11-27 04:19:53',
            ),
            1 => 
            array (
                'id' => 3,
                'urutan' => 2,
                'nama' => 'RTFM',
                'deskripsi' => 'A dedicated team to closely monitor workers’ attendence performance on a daily basis',
                'slug' => 'rtfm',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:20:26',
                'updated_at' => '2023-12-05 15:35:49',
            ),
            2 => 
            array (
                'id' => 4,
                'urutan' => 3,
                'nama' => 'WORKER PARTNER',
                'deskripsi' => 'For managing worker experience and retention, our worker partner Team will always be on stand by to help agents with any inquries after the deployment, such as',
                'slug' => 'worker-partner',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
        ));
        
        
    }
}