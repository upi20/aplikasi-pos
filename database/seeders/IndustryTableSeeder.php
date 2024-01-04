<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class IndustryTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('industry')->delete();
        
        \DB::table('industry')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Logistic',
                'slug' => 'logistic',
                'deskripsi' => '<p>Pengelolaan pengiriman dan gudang Anda dapat dengan mudah teratasi</p>
<p>Rekrut pekerja gudang dan kurir yang tepat melalui layanan Simpel.</p>',
                'foto' => '20231124121230.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 12:12:30',
                'updated_at' => '2023-11-24 12:49:42',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Retail',
                'slug' => 'retail',
                'deskripsi' => '<p>Menciptakan dan menyusun tim yang handal untuk pelanggan bisnismu</p>
<p>Rekrut merchandiser, admin, dan kasir serta kelola kinerja staff retail melalui Simpel.</p>',
                'foto' => '20231124121258.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 12:12:58',
                'updated_at' => '2023-11-24 12:49:51',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Food and Beverage',
                'slug' => 'food-and-beverage',
                'deskripsi' => '<p>Memastikan tim dengan /skill/ terbaik untuk melayani pelanggan bisnismu</p>
<p>Rekrut juru masak, barista, dan server melalui Simpel.</p>',
                'foto' => '20231124121320.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 12:13:20',
                'updated_at' => '2023-11-24 12:49:59',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Finance',
                'slug' => 'finance',
                'deskripsi' => '<p>Memastikan dan meningkatkan kepercayaan pelangganmu</p>
<p>Simpel dapat membantu usaha Anda merekrut dan mengelola staff terpercaya yang akan memberikan layanan terbaik untuk pelanggan bisnismu.</p>',
                'foto' => '20231124121333.png',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 12:13:33',
                'updated_at' => '2023-11-24 12:50:07',
            ),
        ));
        
        
    }
}