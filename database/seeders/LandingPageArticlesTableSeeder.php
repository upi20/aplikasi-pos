<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageArticlesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_articles')->delete();
        
        \DB::table('landing_page_articles')->insert(array (
            0 => 
            array (
                'id' => '1',
                'title' => 'Itro - Never Let You Down',
                'slug' => 'itro-never-let-you-down',
                'description' => NULL,
                'date' => '2024-01-24',
                'link' => 'https://www.youtube.com/watch?v=vFQ1EcdTdrI&pp=ygUDbmNz',
                'created_at' => '2024-01-24 22:26:36',
                'updated_at' => '2024-01-24 23:04:19',
            ),
            1 => 
            array (
                'id' => '2',
                'title' => 'Janji - Heroes Tonight',
                'slug' => 'janji-heroes-tonight',
                'description' => NULL,
                'date' => '2024-01-23',
                'link' => 'https://www.youtube.com/watch?v=3nQNiWdeH2Q&pp=ygUDbmNz',
                'created_at' => '2024-01-24 22:27:04',
                'updated_at' => '2024-01-24 23:04:44',
            ),
            2 => 
            array (
                'id' => '3',
                'title' => 'Last Child X For Revenge - Duka X Serana',
                'slug' => 'last-child-x-for-revenge-duka-x-serana',
                'description' => NULL,
                'date' => '2024-01-25',
                'link' => 'https://www.youtube.com/watch?v=Pe_4niCqX3s',
                'created_at' => '2024-01-24 22:27:46',
                'updated_at' => '2024-01-24 23:02:05',
            ),
        ));
        
        
    }
}