<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageClientGaleryTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_client_galery')->delete();
        
        \DB::table('landing_page_client_galery')->insert(array (
            0 => 
            array (
                'id' => 2,
                'client_id' => 2,
                'urutan' => 1,
                'title' => 'Amazing Run',
                'slug' => 'trans-7-amazing-run',
                'foto' => 'trans-7-amazing-run20240309210713.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:07:13',
                'updated_at' => '2024-03-09 21:07:13',
            ),
            1 => 
            array (
                'id' => 3,
                'client_id' => 9,
                'urutan' => 1,
                'title' => 'Pouyen 1',
                'slug' => 'pouyen-pouyen-1',
                'foto' => 'pouyen-pouyen-120240309210823.webp',
                'date' => '2024-03-10',
                'created_at' => '2024-03-09 21:08:23',
                'updated_at' => '2024-03-09 21:08:23',
            ),
            2 => 
            array (
                'id' => 4,
                'client_id' => 3,
                'urutan' => 1,
                'title' => 'NET. Goes To You',
                'slug' => 'net-net-goes-to-you',
                'foto' => 'net-net-goes-to-you20240309210906.webp',
                'date' => '2024-03-15',
                'created_at' => '2024-03-09 21:09:06',
                'updated_at' => '2024-03-09 21:09:06',
            ),
            3 => 
            array (
                'id' => 5,
                'client_id' => 5,
                'urutan' => 1,
                'title' => 'Winers',
                'slug' => 'tri-winers',
                'foto' => 'tri-winers20240309210951.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:09:51',
                'updated_at' => '2024-03-09 21:09:51',
            ),
            4 => 
            array (
                'id' => 6,
                'client_id' => 5,
                'urutan' => 2,
                'title' => 'SOUND OF TRI',
                'slug' => 'tri-sound-of-tri',
                'foto' => 'tri-sound-of-tri20240309211010.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:10:10',
                'updated_at' => '2024-03-09 21:10:10',
            ),
        ));
        
        
    }
}