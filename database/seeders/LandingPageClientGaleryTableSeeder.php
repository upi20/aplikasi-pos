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
                'id' => '2',
                'client_id' => '2',
                'urutan' => '1',
                'title' => 'Amazing Run',
                'slug' => 'trans-7-amazing-run',
                'foto' => 'trans-7-amazing-run20240309210713.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:07:13',
                'updated_at' => '2024-03-09 21:07:13',
            ),
            1 => 
            array (
                'id' => '3',
                'client_id' => '9',
                'urutan' => '1',
                'title' => 'Pouyen 1',
                'slug' => 'pouyen-pouyen-1',
                'foto' => 'pouyen-pouyen-120240309210823.webp',
                'date' => '2024-03-10',
                'created_at' => '2024-03-09 21:08:23',
                'updated_at' => '2024-03-09 21:08:23',
            ),
            2 => 
            array (
                'id' => '4',
                'client_id' => '3',
                'urutan' => '1',
                'title' => 'NET. Goes To You',
                'slug' => 'net-net-goes-to-you',
                'foto' => 'net-net-goes-to-you20240309210906.webp',
                'date' => '2024-03-15',
                'created_at' => '2024-03-09 21:09:06',
                'updated_at' => '2024-03-09 21:09:06',
            ),
            3 => 
            array (
                'id' => '5',
                'client_id' => '5',
                'urutan' => '1',
                'title' => 'Winers',
                'slug' => 'tri-winers',
                'foto' => 'tri-winers20240309210951.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:09:51',
                'updated_at' => '2024-03-09 21:09:51',
            ),
            4 => 
            array (
                'id' => '6',
                'client_id' => '5',
                'urutan' => '2',
                'title' => 'SOUND OF TRI',
                'slug' => 'tri-sound-of-tri',
                'foto' => 'tri-sound-of-tri20240309211010.webp',
                'date' => '2024-03-09',
                'created_at' => '2024-03-09 21:10:10',
                'updated_at' => '2024-03-09 21:10:10',
            ),
            5 => 
            array (
                'id' => '8',
                'client_id' => '1',
                'urutan' => '2',
                'title' => 'ONDULINE GREEN ROFTOP AWARD',
                'slug' => 'djarum-onduline-green-roftop-award',
                'foto' => 'djarum-onduline-green-roftop-award20240309225428.webp',
                'date' => '2024-03-11',
                'created_at' => '2024-03-09 22:54:28',
                'updated_at' => '2024-03-09 22:57:23',
            ),
            6 => 
            array (
                'id' => '9',
                'client_id' => '1',
                'urutan' => '3',
                'title' => 'OUDLINE KICK OFF MEETING 2024',
                'slug' => 'djarum-oudline-kick-off-meeting-2024',
                'foto' => 'djarum-oudline-kick-off-meeting-202420240309225514.webp',
                'date' => '2024-03-11',
                'created_at' => '2024-03-09 22:55:14',
                'updated_at' => '2024-03-09 22:57:17',
            ),
            7 => 
            array (
                'id' => '10',
                'client_id' => '1',
                'urutan' => '4',
                'title' => 'PRESS CONFERENCE RECHEESE FACTORY CHICKN NUGET',
                'slug' => 'djarum-press-conference-recheese-factory-chickn-nuget',
                'foto' => 'djarum-press-conference-recheese-factory-chickn-nuget20240309225617.webp',
                'date' => '2024-03-11',
                'created_at' => '2024-03-09 22:56:17',
                'updated_at' => '2024-03-09 22:57:12',
            ),
            8 => 
            array (
                'id' => '11',
                'client_id' => '22',
                'urutan' => '1',
                'title' => 'WKG SPECTA - dibalik cahaya',
                'slug' => 'warung-kopi-gunung-wkg-specta-dibalik-cahaya',
                'foto' => 'warung-kopi-gunung-wkg-specta-dibalik-cahaya20240312224121.webp',
                'date' => '2024-03-13',
                'created_at' => '2024-03-12 22:41:21',
                'updated_at' => '2024-03-12 22:41:21',
            ),
        ));
        
        
    }
}