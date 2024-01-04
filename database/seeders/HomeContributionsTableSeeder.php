<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeContributionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_contributions')->delete();
        
        \DB::table('home_contributions')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Isep Lutpi Lutpi Nur',
                'type' => 'Worker',
                'company' => 'Fullstack web programmer',
                'industry' => 'Technology',
                'website_company' => 'https://iseplutpi.site',
                'email' => 'iseplutpinur7@gmail.com',
                'whatsapp' => '+6285798132505',
                'position' => 'Full stack develpoer',
                'created_at' => '2023-11-23 20:55:35',
                'updated_at' => '2023-11-23 20:55:35',
            ),
            1 => 
            array (
                'id' => 3,
                'name' => 'MUHAMAD TAUFIQ HIDAYATULOH',
                'type' => 'Company',
                'company' => 'AAAA',
                'industry' => 'Technology',
                'website_company' => 'https://iseplutpi.site',
                'email' => 'mhtaufi21@gmail.com',
                'whatsapp' => '+6285798132505',
                'position' => 'Full stack develpoer',
                'created_at' => '2023-11-23 21:10:04',
                'updated_at' => '2023-11-23 21:10:04',
            ),
            2 => 
            array (
                'id' => 4,
                'name' => 've tes',
                'type' => 'Worker',
                'company' => 'simp',
                'industry' => 'hm',
                'website_company' => 'www.co.id',
                'email' => 'vertika.aprilolita@gmail.com',
                'whatsapp' => '082225503339',
                'position' => 'hr',
                'created_at' => '2023-12-04 16:05:55',
                'updated_at' => '2023-12-04 16:05:55',
            ),
        ));
        
        
    }
}