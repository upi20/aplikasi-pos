<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeClientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_clients')->delete();
        
        \DB::table('home_clients')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'ag',
                'foto' => '20231123001303.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:13:03',
                'updated_at' => '2023-11-23 00:13:03',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Dannon',
                'foto' => '20231123001335.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:13:35',
                'updated_at' => '2023-11-23 00:13:35',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Gojek',
                'foto' => '20231123001345.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:13:45',
                'updated_at' => '2023-11-23 00:13:45',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Higo',
                'foto' => '20231123001354.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:13:54',
                'updated_at' => '2023-11-23 00:13:54',
            ),
            4 => 
            array (
                'id' => 5,
                'urutan' => 5,
                'nama' => 'Paxel',
                'foto' => '20231123001405.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:14:05',
                'updated_at' => '2023-11-23 00:14:22',
            ),
            5 => 
            array (
                'id' => 6,
                'urutan' => 6,
                'nama' => 'Grab',
                'foto' => '20231123001416.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:14:16',
                'updated_at' => '2023-11-23 00:14:16',
            ),
            6 => 
            array (
                'id' => 7,
                'urutan' => 7,
                'nama' => 'Lion Parcel',
                'foto' => '20231123001438.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:14:38',
                'updated_at' => '2023-11-23 00:14:38',
            ),
            7 => 
            array (
                'id' => 8,
                'urutan' => 8,
                'nama' => 'Anteraja',
                'foto' => '20231123001452.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:14:52',
                'updated_at' => '2023-11-23 00:14:52',
            ),
            8 => 
            array (
                'id' => 9,
                'urutan' => 9,
                'nama' => 'Traveloka',
                'foto' => '20231123001502.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:15:02',
                'updated_at' => '2023-11-23 00:15:02',
            ),
            9 => 
            array (
                'id' => 10,
                'urutan' => 10,
                'nama' => 'Shopee Express',
                'foto' => '20231123001514.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:15:14',
                'updated_at' => '2023-11-23 00:15:14',
            ),
            10 => 
            array (
                'id' => 11,
                'urutan' => 11,
                'nama' => 'MoKa',
                'foto' => '20231123001523.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:15:23',
                'updated_at' => '2023-11-23 00:15:35',
            ),
            11 => 
            array (
                'id' => 12,
                'urutan' => 13,
                'nama' => 'O',
                'foto' => '20231123001547.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:15:47',
                'updated_at' => '2023-11-23 00:18:46',
            ),
            12 => 
            array (
                'id' => 13,
                'urutan' => 14,
                'nama' => 'Zyrek',
                'foto' => '20231123001557.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:15:57',
                'updated_at' => '2023-11-23 00:17:44',
            ),
            13 => 
            array (
                'id' => 14,
                'urutan' => 15,
                'nama' => 'Adira',
                'foto' => '20231123001605.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:16:05',
                'updated_at' => '2023-11-23 00:18:59',
            ),
            14 => 
            array (
                'id' => 15,
                'urutan' => 16,
                'nama' => 'JX',
                'foto' => '20231123001616.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:16:16',
                'updated_at' => '2023-11-23 00:17:44',
            ),
            15 => 
            array (
                'id' => 16,
                'urutan' => 12,
                'nama' => 'Halodoc',
                'foto' => '20231123001741.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:17:41',
                'updated_at' => '2023-11-23 00:18:39',
            ),
            16 => 
            array (
                'id' => 17,
                'urutan' => 17,
                'nama' => 'Ninja',
                'foto' => '20231123001914.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:19:14',
                'updated_at' => '2023-11-23 00:19:14',
            ),
            17 => 
            array (
                'id' => 18,
                'urutan' => 18,
                'nama' => 'Ocbcnsp',
                'foto' => '20231123001923.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:19:23',
                'updated_at' => '2023-11-23 00:19:23',
            ),
            18 => 
            array (
                'id' => 19,
                'urutan' => 19,
                'nama' => 'Unilever',
                'foto' => '20231123001934.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:19:34',
                'updated_at' => '2023-11-23 00:19:34',
            ),
            19 => 
            array (
                'id' => 20,
                'urutan' => 20,
                'nama' => 'Shipper',
                'foto' => '20231123001944.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 00:19:44',
                'updated_at' => '2023-11-23 00:19:44',
            ),
        ));
        
        
    }
}