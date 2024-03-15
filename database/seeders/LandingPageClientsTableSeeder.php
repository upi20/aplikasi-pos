<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageClientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_clients')->delete();
        
        \DB::table('landing_page_clients')->insert(array (
            0 => 
            array (
                'id' => '1',
                'urutan' => '1',
                'title' => 'Djarum',
                'slug' => 'djarum',
                'foto' => 'djarum20240121150255.png',
                'created_at' => '2024-01-21 15:02:55',
                'updated_at' => '2024-01-21 15:02:55',
            ),
            1 => 
            array (
                'id' => '2',
                'urutan' => '2',
                'title' => 'Trans 7',
                'slug' => 'trans-7',
                'foto' => 'trans-720240124001204.png',
                'created_at' => '2024-01-24 00:12:04',
                'updated_at' => '2024-01-24 00:12:04',
            ),
            2 => 
            array (
                'id' => '3',
                'urutan' => '3',
                'title' => 'Net.',
                'slug' => 'net',
                'foto' => 'net20240124003616.png',
                'created_at' => '2024-01-24 00:19:45',
                'updated_at' => '2024-01-24 00:36:16',
            ),
            3 => 
            array (
                'id' => '4',
                'urutan' => '4',
                'title' => 'Kawasaki',
                'slug' => 'kawasaki',
                'foto' => 'kawasaki20240124002230.png',
                'created_at' => '2024-01-24 00:22:30',
                'updated_at' => '2024-01-24 00:22:30',
            ),
            4 => 
            array (
                'id' => '5',
                'urutan' => '5',
                'title' => 'Tri',
                'slug' => 'tri',
                'foto' => 'tri20240124002249.png',
                'created_at' => '2024-01-24 00:22:49',
                'updated_at' => '2024-01-24 00:22:49',
            ),
            5 => 
            array (
                'id' => '6',
                'urutan' => '6',
                'title' => 'Galenium',
                'slug' => 'galenium',
                'foto' => 'galenium20240124002300.png',
                'created_at' => '2024-01-24 00:23:00',
                'updated_at' => '2024-01-24 00:23:00',
            ),
            6 => 
            array (
                'id' => '7',
                'urutan' => '7',
                'title' => 'Kimia Farma',
                'slug' => 'kimia-farma',
                'foto' => 'kimia-farma20240124002322.png',
                'created_at' => '2024-01-24 00:23:22',
                'updated_at' => '2024-01-24 00:23:22',
            ),
            7 => 
            array (
                'id' => '8',
                'urutan' => '8',
                'title' => 'Bayer',
                'slug' => 'bayer',
                'foto' => 'bayer20240124002351.png',
                'created_at' => '2024-01-24 00:23:51',
                'updated_at' => '2024-01-24 00:23:51',
            ),
            8 => 
            array (
                'id' => '9',
                'urutan' => '9',
                'title' => 'Pouyen',
                'slug' => 'pouyen',
                'foto' => 'pouyen20240124002408.png',
                'created_at' => '2024-01-24 00:24:08',
                'updated_at' => '2024-01-24 00:24:08',
            ),
            9 => 
            array (
                'id' => '10',
                'urutan' => '10',
                'title' => 'Showa',
                'slug' => 'showa',
                'foto' => 'showa20240124002426.png',
                'created_at' => '2024-01-24 00:24:26',
                'updated_at' => '2024-01-24 00:24:26',
            ),
            10 => 
            array (
                'id' => '11',
                'urutan' => '11',
                'title' => 'Sequis',
                'slug' => 'sequis',
                'foto' => 'sequis20240124002434.png',
                'created_at' => '2024-01-24 00:24:34',
                'updated_at' => '2024-01-24 00:24:34',
            ),
            11 => 
            array (
                'id' => '12',
                'urutan' => '12',
                'title' => 'Harris Hotel',
                'slug' => 'harris-hotel',
                'foto' => 'harris-hotel20240124002448.png',
                'created_at' => '2024-01-24 00:24:48',
                'updated_at' => '2024-01-24 00:24:48',
            ),
            12 => 
            array (
                'id' => '13',
                'urutan' => '13',
                'title' => 'Kemenkop UKM',
                'slug' => 'kemenkop-ukm',
                'foto' => 'kemenkop-ukm20240124003117.png',
                'created_at' => '2024-01-24 00:24:59',
                'updated_at' => '2024-01-24 00:31:17',
            ),
            13 => 
            array (
                'id' => '18',
                'urutan' => '1',
                'title' => 'Richeesee Factory',
                'slug' => 'richeesee-factory',
                'foto' => 'richeesee-factory20240309185059.png',
                'created_at' => '2024-03-09 18:47:58',
                'updated_at' => '2024-03-09 18:50:59',
            ),
            14 => 
            array (
                'id' => '21',
                'urutan' => '1',
                'title' => 'Onduline',
                'slug' => 'onduline',
                'foto' => 'onduline20240309225813.jpg',
                'created_at' => '2024-03-09 22:58:13',
                'updated_at' => '2024-03-09 22:58:13',
            ),
            15 => 
            array (
                'id' => '22',
                'urutan' => '14',
                'title' => 'Warung Kopi Gunung',
                'slug' => 'warung-kopi-gunung',
                'foto' => 'warung-kopi-gunung20240309225950.jpg',
                'created_at' => '2024-03-09 22:59:50',
                'updated_at' => '2024-03-09 22:59:50',
            ),
        ));
        
        
    }
}