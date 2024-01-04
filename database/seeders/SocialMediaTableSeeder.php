<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SocialMediaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('social_media')->delete();
        
        \DB::table('social_media')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Youtube',
                'slug' => 'youtube',
                'link' => 'https://www.youtube.com/@PojokCode',
                'foto' => '20231128021307.png',
                'icon' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:13:07',
                'updated_at' => '2023-11-28 02:13:07',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Instagram',
                'slug' => 'instagram',
                'link' => 'https://www.instagram.com/iseplutpinur/',
                'foto' => '20231128021353.png',
                'icon' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:13:53',
                'updated_at' => '2023-11-28 02:13:53',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Facebook',
                'slug' => 'facebook',
                'link' => 'https://web.facebook.com/iseplutpinur7/',
                'foto' => '20231128021426.png',
                'icon' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:14:26',
                'updated_at' => '2023-11-28 02:14:26',
            ),
        ));
        
        
    }
}