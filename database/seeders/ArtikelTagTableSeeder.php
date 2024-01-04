<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ArtikelTagTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('artikel_tag')->delete();
        
        \DB::table('artikel_tag')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'keuangan',
                'slug' => 'keuangan',
                'status' => 1,
                'created_at' => '2023-09-01 01:28:45',
                'updated_at' => '2023-09-01 01:28:45',
            ),
            1 => 
            array (
                'id' => 2,
                'nama' => 'Gen-Z',
                'slug' => 'gen-z',
                'status' => 1,
                'created_at' => '2023-09-01 01:28:45',
                'updated_at' => '2023-09-01 01:28:45',
            ),
            2 => 
            array (
                'id' => 3,
                'nama' => 'wirausaha',
                'slug' => 'wirausaha',
                'status' => 1,
                'created_at' => '2023-09-01 01:58:00',
                'updated_at' => '2023-09-01 01:58:00',
            ),
            3 => 
            array (
                'id' => 4,
                'nama' => 'cemporians',
                'slug' => 'cemporians',
                'status' => 1,
                'created_at' => '2023-09-01 01:58:00',
                'updated_at' => '2023-09-01 01:58:00',
            ),
            4 => 
            array (
                'id' => 5,
                'nama' => 'tips',
                'slug' => 'tips',
                'status' => 1,
                'created_at' => '2023-09-01 01:58:00',
                'updated_at' => '2023-09-01 01:58:00',
            ),
            5 => 
            array (
                'id' => 6,
                'nama' => 'tipsberwirausaha',
                'slug' => 'tipsberwirausaha',
                'status' => 1,
                'created_at' => '2023-09-01 01:58:00',
                'updated_at' => '2023-09-01 01:58:00',
            ),
            6 => 
            array (
                'id' => 7,
                'nama' => 'Cibaduyut',
                'slug' => 'cibaduyut',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            7 => 
            array (
                'id' => 8,
                'nama' => 'Bandung',
                'slug' => 'bandung',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            8 => 
            array (
                'id' => 9,
                'nama' => 'Fotografi',
                'slug' => 'fotografi',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            9 => 
            array (
                'id' => 10,
                'nama' => 'Kamera',
                'slug' => 'kamera',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            10 => 
            array (
                'id' => 11,
                'nama' => 'Foto',
                'slug' => 'foto',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            11 => 
            array (
                'id' => 12,
                'nama' => 'Sepatukulit',
                'slug' => 'sepatukulit',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            12 => 
            array (
                'id' => 13,
                'nama' => 'Sepatu',
                'slug' => 'sepatu',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            13 => 
            array (
                'id' => 14,
                'nama' => 'Makam',
                'slug' => 'makam',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            14 => 
            array (
                'id' => 15,
                'nama' => 'jalanjalan',
                'slug' => 'jalanjalan',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            15 => 
            array (
                'id' => 16,
                'nama' => 'Wisata',
                'slug' => 'wisata',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            16 => 
            array (
                'id' => 17,
                'nama' => 'fotografer',
                'slug' => 'fotografer',
                'status' => 1,
                'created_at' => '2023-09-01 02:07:46',
                'updated_at' => '2023-09-01 02:07:46',
            ),
            17 => 
            array (
                'id' => 18,
                'nama' => 'AIDA',
                'slug' => 'aida',
                'status' => 1,
                'created_at' => '2023-09-01 02:21:12',
                'updated_at' => '2023-09-01 02:21:12',
            ),
            18 => 
            array (
                'id' => 19,
                'nama' => 'Marketing',
                'slug' => 'marketing',
                'status' => 1,
                'created_at' => '2023-09-01 02:21:12',
                'updated_at' => '2023-09-01 02:21:12',
            ),
            19 => 
            array (
                'id' => 20,
                'nama' => 'Pemasaran',
                'slug' => 'pemasaran',
                'status' => 1,
                'created_at' => '2023-09-01 02:21:12',
                'updated_at' => '2023-09-01 02:21:12',
            ),
            20 => 
            array (
                'id' => 21,
                'nama' => 'Digitalmarketing',
                'slug' => 'digitalmarketing',
                'status' => 1,
                'created_at' => '2023-09-01 02:21:12',
                'updated_at' => '2023-09-01 02:21:12',
            ),
            21 => 
            array (
                'id' => 22,
                'nama' => 'bersaing',
                'slug' => 'bersaing',
                'status' => 1,
                'created_at' => '2023-09-01 05:59:49',
                'updated_at' => '2023-09-01 05:59:49',
            ),
            22 => 
            array (
                'id' => 23,
                'nama' => 'kompetitor',
                'slug' => 'kompetitor',
                'status' => 1,
                'created_at' => '2023-09-01 05:59:49',
                'updated_at' => '2023-09-01 05:59:49',
            ),
            23 => 
            array (
                'id' => 24,
                'nama' => 'sampah',
                'slug' => 'sampah',
                'status' => 1,
                'created_at' => '2023-09-22 14:45:51',
                'updated_at' => '2023-09-22 14:45:51',
            ),
            24 => 
            array (
                'id' => 25,
                'nama' => 'sampahplastik',
                'slug' => 'sampahplastik',
                'status' => 1,
                'created_at' => '2023-09-22 14:45:51',
                'updated_at' => '2023-09-22 14:45:51',
            ),
            25 => 
            array (
                'id' => 26,
                'nama' => 'daurulang',
                'slug' => 'daurulang',
                'status' => 1,
                'created_at' => '2023-09-22 14:45:51',
                'updated_at' => '2023-09-22 14:45:51',
            ),
            26 => 
            array (
                'id' => 27,
                'nama' => 'resep',
                'slug' => 'resep',
                'status' => 1,
                'created_at' => '2023-09-23 15:33:02',
                'updated_at' => '2023-09-23 15:33:02',
            ),
            27 => 
            array (
                'id' => 28,
                'nama' => 'kuekering',
                'slug' => 'kuekering',
                'status' => 1,
                'created_at' => '2023-09-23 15:33:02',
                'updated_at' => '2023-09-23 15:33:02',
            ),
            28 => 
            array (
                'id' => 29,
                'nama' => 'pastry',
                'slug' => 'pastry',
                'status' => 1,
                'created_at' => '2023-09-23 15:33:02',
                'updated_at' => '2023-09-23 15:33:02',
            ),
            29 => 
            array (
                'id' => 30,
                'nama' => 'bakery',
                'slug' => 'bakery',
                'status' => 1,
                'created_at' => '2023-09-23 15:33:02',
                'updated_at' => '2023-09-23 15:33:02',
            ),
        ));
        
        
    }
}