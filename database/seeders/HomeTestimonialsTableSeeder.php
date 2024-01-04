<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeTestimonialsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_testimonials')->delete();
        
        \DB::table('home_testimonials')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Sarah Tan',
                'sebagai' => 'HR Manager',
                'foto' => '20231122232837.jpg',
                'testimoni' => 'Saya sangat terkesan dengan kemudahan dan efisiensi platform pencari kerja Simpel. Membantu saya menemukan kandidat terbaik untuk perusahaan kami secara cepat dan tanpa kesulitan.',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-22 23:28:37',
                'updated_at' => '2023-11-22 23:52:40',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Andi Setiawan',
                'sebagai' => 'Head of Recruitment',
                'foto' => '20231122232916.jpg',
                'testimoni' => 'Sebagai kepala rekrutmen, Simpel benar-benar mengubah cara kami menangani proses perekrutan. Fitur pencarian yang cerdas dan antarmuka yang intuitif membuatnya jauh lebih efisien.',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-22 23:29:16',
                'updated_at' => '2023-11-22 23:29:16',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Anisa Putri',
                'sebagai' => 'Recruitment Analyst',
                'foto' => '20231122232945.jpg',
                'testimoni' => 'Simpel bukan hanya sekadar platform pencarian kerja, tetapi juga alat analisis yang kuat. Saya dapat melacak tren rekrutmen dan membuat keputusan berdasarkan data yang akurat.',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-22 23:29:45',
                'updated_at' => '2023-11-22 23:29:45',
            ),
        ));
        
        
    }
}