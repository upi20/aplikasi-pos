<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FooterLinkListTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('footer_link_list')->delete();
        
        \DB::table('footer_link_list')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Our product',
                'slug' => 'our-product',
                'link' => '/product',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:38:12',
                'updated_at' => '2023-11-28 02:40:43',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Our clients',
                'slug' => 'our-clients',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:38:49',
                'updated_at' => '2023-11-28 02:38:49',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Research management',
                'slug' => 'research-management',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:39:12',
                'updated_at' => '2023-11-28 02:39:12',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Man power',
                'slug' => 'man-power',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:39:36',
                'updated_at' => '2023-11-28 02:39:36',
            ),
            4 => 
            array (
                'id' => 5,
                'urutan' => 5,
                'nama' => 'Field marketing management',
                'slug' => 'field-marketing-management',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:39:50',
                'updated_at' => '2023-11-28 02:39:50',
            ),
            5 => 
            array (
                'id' => 6,
                'urutan' => 6,
                'nama' => 'Customers experience management',
                'slug' => 'customers-experience-management',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:40:02',
                'updated_at' => '2023-11-28 02:40:02',
            ),
            6 => 
            array (
                'id' => 7,
                'urutan' => 7,
                'nama' => 'Crowd source management',
                'slug' => 'crowd-source-management',
                'link' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-28 02:40:10',
                'updated_at' => '2023-11-28 02:40:10',
            ),
        ));
        
        
    }
}