<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeSupportItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_support_item')->delete();
        
        \DB::table('home_support_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'support_id' => 1,
                'urutan' => 1,
                'nama' => 'Contact center',
                'created_at' => '2023-11-23 10:23:53',
                'updated_at' => '2023-11-23 10:23:53',
            ),
            1 => 
            array (
                'id' => 2,
                'support_id' => 1,
                'urutan' => 2,
                'nama' => 'Tele sales',
                'created_at' => '2023-11-23 10:23:59',
                'updated_at' => '2023-11-23 10:23:59',
            ),
            2 => 
            array (
                'id' => 3,
                'support_id' => 1,
                'urutan' => 3,
                'nama' => 'Retention',
                'created_at' => '2023-11-23 10:24:05',
                'updated_at' => '2023-11-23 10:24:05',
            ),
            3 => 
            array (
                'id' => 4,
                'support_id' => 1,
                'urutan' => 4,
                'nama' => 'Escalation support',
                'created_at' => '2023-11-23 10:24:10',
                'updated_at' => '2023-11-23 10:24:10',
            ),
            4 => 
            array (
                'id' => 5,
                'support_id' => 1,
                'urutan' => 5,
                'nama' => 'Desk collection',
                'created_at' => '2023-11-23 10:24:15',
                'updated_at' => '2023-11-23 10:24:15',
            ),
            5 => 
            array (
                'id' => 6,
                'support_id' => 2,
                'urutan' => 1,
                'nama' => 'Field sales',
                'created_at' => '2023-11-23 10:24:33',
                'updated_at' => '2023-11-23 10:25:32',
            ),
            6 => 
            array (
                'id' => 7,
                'support_id' => 2,
                'urutan' => 2,
                'nama' => 'Field sales Field surveyor',
                'created_at' => '2023-11-23 10:25:41',
                'updated_at' => '2023-11-23 10:26:55',
            ),
            7 => 
            array (
                'id' => 8,
                'support_id' => 2,
                'urutan' => 3,
                'nama' => 'Merchandiser',
                'created_at' => '2023-11-23 10:27:03',
                'updated_at' => '2023-11-23 10:27:03',
            ),
            8 => 
            array (
                'id' => 9,
                'support_id' => 2,
                'urutan' => 4,
                'nama' => 'SPG/SPB',
                'created_at' => '2023-11-23 10:27:10',
                'updated_at' => '2023-11-23 10:27:10',
            ),
            9 => 
            array (
                'id' => 10,
                'support_id' => 3,
                'urutan' => 1,
                'nama' => 'Admin',
                'created_at' => '2023-11-23 10:27:45',
                'updated_at' => '2023-11-23 10:27:45',
            ),
            10 => 
            array (
                'id' => 11,
                'support_id' => 3,
                'urutan' => 2,
                'nama' => 'Data Processing',
                'created_at' => '2023-11-23 10:27:52',
                'updated_at' => '2023-11-23 10:27:52',
            ),
            11 => 
            array (
                'id' => 12,
                'support_id' => 3,
                'urutan' => 3,
                'nama' => 'Data Verification',
                'created_at' => '2023-11-23 10:27:59',
                'updated_at' => '2023-11-23 10:27:59',
            ),
            12 => 
            array (
                'id' => 13,
                'support_id' => 4,
                'urutan' => 1,
                'nama' => 'Warehouse Worker',
                'created_at' => '2023-11-23 10:28:16',
                'updated_at' => '2023-11-23 10:28:16',
            ),
            13 => 
            array (
                'id' => 14,
                'support_id' => 4,
                'urutan' => 2,
                'nama' => 'Admin',
                'created_at' => '2023-11-23 10:28:21',
                'updated_at' => '2023-11-23 10:28:21',
            ),
            14 => 
            array (
                'id' => 15,
                'support_id' => 4,
                'urutan' => 3,
                'nama' => 'Driver',
                'created_at' => '2023-11-23 10:28:27',
                'updated_at' => '2023-11-23 10:28:27',
            ),
            15 => 
            array (
                'id' => 16,
                'support_id' => 4,
                'urutan' => 4,
                'nama' => 'Courier',
                'created_at' => '2023-11-23 10:28:32',
                'updated_at' => '2023-11-23 10:28:32',
            ),
        ));
        
        
    }
}