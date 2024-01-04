<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductRecruitmentProcessesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_recruitment_processes')->delete();
        
        \DB::table('product_recruitment_processes')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Sourcing',
                'slug' => 'sourcing',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 03:44:04',
                'updated_at' => '2023-11-27 03:44:04',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Talent Pool',
                'slug' => 'talent-pool',
                'deskripsi' => '<p>Our sourcing team will find you the best candidates through:</p>
<ul>
<li>Simpel internal sourching system, Bursa kerja, with a network of 1,000,000+ talents of diverse skill set from all over Indonesia</li>
<li>External sourcing supported by rogorous screening to match your requirements</li>
</ul>',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 03:44:20',
                'updated_at' => '2023-11-27 03:44:20',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Rigorous Screening Method',
                'slug' => 'rigorous-screening-method',
                'deskripsi' => '<p>Top- quality workers are screened through our meticulous profile, skills, woek experiences assesments to ensure validity and job knowledge</p>',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 03:44:42',
                'updated_at' => '2023-11-27 03:44:42',
            ),
        ));
        
        
    }
}