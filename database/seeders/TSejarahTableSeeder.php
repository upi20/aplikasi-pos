<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TSejarahTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('t_sejarah')->delete();
        
        \DB::table('t_sejarah')->insert(array (
            0 => 
            array (
                'id' => 3,
            'nama' => 'Pusat Pendidikan dan Pelatihan Teknologi Mineral dan Batubara (Pusdiklat TMB - 2001)',
            'keterangan' => '<p>Berdasarkan SK Menteri ESDM Nomor 150 tahun 2001 dan Nomor 1915 tahun 2001, PPTP berkembang menjadi Pusat Pendidikan dan Pelatihan Teknologi Mineral dan Batubara (Pusdiklat TMB) berada di lingkungan Badiklat ESDM</p>',
                'foto' => '20250312091601.png',
                'tahun' => 2001,
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'id' => 6,
            'nama' => 'Pusat Pendidikan dan Pelatihan Mineral dan Batubara (Pusdiklat Minerba - 2010)',
            'keterangan' => '<p>Peraturan Menteri ESDM Nomor 18 Tahun 2010 tentang Organisasi dan Tata Kerja Kementerian ESDM menetapkan nomenklatur baru, yaitu Pusdiklat TMB menjadi Pusat Pendidikan dan Pelatihan Mineral dan Batubara (Pusdiklat Minerba).</p>',
                'foto' => '20250312091542.png',
                'tahun' => 2010,
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'id' => 7,
            'nama' => 'Pusat Pengembangan Sumber Daya Manusia Geologi, Mineral dan Batubara (PPSDM GEOMINERBA - 2016)',
            'keterangan' => '<p>Peraturan Menteri ESDM Nomor 13 Tahun 2016 tanggal 16 Mei 2016 tentang Organisasi dan Tata Kerja Kementerian ESDM menetapkan nomenklatur baru Pusdiklat Minerba menjadi Pusat Pengembangan Sumber Daya Manusia Geologi, Mineral dan Batubara (PPSDM Geominerba).</p>',
                'foto' => '20250312091351.png',
                'tahun' => 2016,
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}