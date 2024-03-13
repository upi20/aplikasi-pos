<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PMenuFrontendsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('p_menu_frontends')->delete();
        
        \DB::table('p_menu_frontends')->insert(array (
            0 => 
            array (
                'id' => '1',
                'parent_id' => NULL,
                'title' => 'Home',
                'icon' => NULL,
                'route' => '__base_url__',
                'sequence' => '1',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-20 14:26:10',
                'updated_at' => '2023-12-05 15:37:04',
            ),
            1 => 
            array (
                'id' => '18',
                'parent_id' => NULL,
                'title' => 'Contact',
                'icon' => NULL,
                'route' => 'contact',
                'sequence' => '7',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-20 14:47:10',
                'updated_at' => '2023-11-25 22:28:26',
            ),
            2 => 
            array (
                'id' => '20',
                'parent_id' => NULL,
                'title' => 'Article',
                'icon' => NULL,
                'route' => 'article',
                'sequence' => '6',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-09-02 00:45:45',
                'updated_at' => '2023-11-25 22:28:07',
            ),
            3 => 
            array (
                'id' => '37',
                'parent_id' => NULL,
                'title' => 'About Us',
                'icon' => NULL,
                'route' => 'about',
                'sequence' => '5',
                'active' => '0',
                'type' => '1',
                'created_at' => '2023-08-22 15:08:07',
                'updated_at' => '2023-11-22 14:07:21',
            ),
            4 => 
            array (
                'id' => '40',
                'parent_id' => NULL,
                'title' => 'Product',
                'icon' => NULL,
                'route' => 'product',
                'sequence' => '2',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-22 14:06:43',
                'updated_at' => '2023-11-22 14:06:54',
            ),
            5 => 
            array (
                'id' => '41',
                'parent_id' => NULL,
                'title' => 'Industry',
                'icon' => NULL,
                'route' => 'industry',
                'sequence' => '3',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-22 14:07:07',
                'updated_at' => '2023-11-22 14:07:21',
            ),
            6 => 
            array (
                'id' => '42',
                'parent_id' => NULL,
                'title' => 'opportunity',
                'icon' => NULL,
                'route' => 'register',
                'sequence' => '4',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-22 14:07:15',
                'updated_at' => '2023-12-05 19:51:32',
            ),
        ));
        
        
    }
}