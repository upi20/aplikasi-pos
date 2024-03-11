<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class NotifAdminAtasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('notif_admin_atas')->delete();
        
        \DB::table('notif_admin_atas')->insert(array (
            0 => 
            array (
                'id' => '1',
                'nama' => 'Pelatihan habis',
                'deskripsi' => 'Mohon maaf. Semua pelatihan di tahun 2023 sudah selesai dan akan kembali dibuka pada dibulan Februari 2024',
                'dari' => '2023-10-23',
                'sampai' => '2023-10-25',
                'link' => NULL,
                'link_nama' => NULL,
                'created_at' => '2023-10-26 20:02:17',
                'updated_at' => '2023-10-26 20:15:13',
            ),
        ));
        
        
    }
}