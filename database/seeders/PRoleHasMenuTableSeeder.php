<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PRoleHasMenuTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('p_role_has_menu')->delete();
        
        \DB::table('p_role_has_menu')->insert(array (
            0 => 
            array (
                'id' => '26',
                'role_id' => '1',
                'menu_id' => '405',
                'created_at' => '2023-01-15 14:52:15',
                'updated_at' => '2023-01-15 14:52:15',
            ),
            1 => 
            array (
                'id' => '27',
                'role_id' => '1',
                'menu_id' => '406',
                'created_at' => '2023-01-15 14:52:44',
                'updated_at' => '2023-01-15 14:52:44',
            ),
            2 => 
            array (
                'id' => '48',
                'role_id' => '1',
                'menu_id' => '368',
                'created_at' => '2023-01-17 21:46:07',
                'updated_at' => '2023-01-17 21:46:07',
            ),
            3 => 
            array (
                'id' => '49',
                'role_id' => '1',
                'menu_id' => '369',
                'created_at' => '2023-01-17 21:46:13',
                'updated_at' => '2023-01-17 21:46:13',
            ),
            4 => 
            array (
                'id' => '98',
                'role_id' => '1',
                'menu_id' => '402',
                'created_at' => '2023-01-22 17:14:47',
                'updated_at' => '2023-01-22 17:14:47',
            ),
            5 => 
            array (
                'id' => '100',
                'role_id' => '1',
                'menu_id' => '394',
                'created_at' => '2023-01-22 17:14:55',
                'updated_at' => '2023-01-22 17:14:55',
            ),
            6 => 
            array (
                'id' => '155',
                'role_id' => '1',
                'menu_id' => '398',
                'created_at' => '2023-03-25 00:10:13',
                'updated_at' => '2023-03-25 00:10:13',
            ),
            7 => 
            array (
                'id' => '157',
                'role_id' => '1',
                'menu_id' => '399',
                'created_at' => '2023-03-25 00:10:18',
                'updated_at' => '2023-03-25 00:10:18',
            ),
            8 => 
            array (
                'id' => '358',
                'role_id' => '1',
                'menu_id' => '401',
                'created_at' => '2023-07-25 12:15:24',
                'updated_at' => '2023-07-25 12:15:24',
            ),
            9 => 
            array (
                'id' => '380',
                'role_id' => '1',
                'menu_id' => '426',
                'created_at' => '2023-07-27 13:34:18',
                'updated_at' => '2023-07-27 13:34:18',
            ),
            10 => 
            array (
                'id' => '381',
                'role_id' => '1',
                'menu_id' => '397',
                'created_at' => '2023-07-27 13:34:36',
                'updated_at' => '2023-07-27 13:34:36',
            ),
            11 => 
            array (
                'id' => '451',
                'role_id' => '1',
                'menu_id' => '345',
                'created_at' => '2023-09-06 18:40:09',
                'updated_at' => '2023-09-06 18:40:09',
            ),
            12 => 
            array (
                'id' => '470',
                'role_id' => '1',
                'menu_id' => '448',
                'created_at' => '2023-09-06 18:45:00',
                'updated_at' => '2023-09-06 18:45:00',
            ),
            13 => 
            array (
                'id' => '477',
                'role_id' => '1',
                'menu_id' => '411',
                'created_at' => '2023-09-06 18:45:17',
                'updated_at' => '2023-09-06 18:45:17',
            ),
            14 => 
            array (
                'id' => '479',
                'role_id' => '1',
                'menu_id' => '373',
                'created_at' => '2023-09-06 18:45:42',
                'updated_at' => '2023-09-06 18:45:42',
            ),
            15 => 
            array (
                'id' => '481',
                'role_id' => '1',
                'menu_id' => '386',
                'created_at' => '2023-09-06 18:48:38',
                'updated_at' => '2023-09-06 18:48:38',
            ),
            16 => 
            array (
                'id' => '507',
                'role_id' => '1',
                'menu_id' => '361',
                'created_at' => '2023-11-21 17:10:26',
                'updated_at' => '2023-11-21 17:10:26',
            ),
            17 => 
            array (
                'id' => '508',
                'role_id' => '1',
                'menu_id' => '367',
                'created_at' => '2023-11-21 17:10:35',
                'updated_at' => '2023-11-21 17:10:35',
            ),
            18 => 
            array (
                'id' => '542',
                'role_id' => '1',
                'menu_id' => '494',
                'created_at' => '2023-11-28 02:28:04',
                'updated_at' => '2023-11-28 02:28:04',
            ),
            19 => 
            array (
                'id' => '543',
                'role_id' => '1',
                'menu_id' => '393',
                'created_at' => '2023-11-28 02:28:13',
                'updated_at' => '2023-11-28 02:28:13',
            ),
            20 => 
            array (
                'id' => '548',
                'role_id' => '1',
                'menu_id' => '496',
                'created_at' => '2024-01-23 21:59:31',
                'updated_at' => '2024-01-23 21:59:31',
            ),
            21 => 
            array (
                'id' => '549',
                'role_id' => '1',
                'menu_id' => '495',
                'created_at' => '2024-01-23 22:01:04',
                'updated_at' => '2024-01-23 22:01:04',
            ),
            22 => 
            array (
                'id' => '555',
                'role_id' => '1',
                'menu_id' => '497',
                'created_at' => '2024-01-23 22:15:18',
                'updated_at' => '2024-01-23 22:15:18',
            ),
            23 => 
            array (
                'id' => '556',
                'role_id' => '1',
                'menu_id' => '501',
                'created_at' => '2024-01-23 22:15:33',
                'updated_at' => '2024-01-23 22:15:33',
            ),
            24 => 
            array (
                'id' => '558',
                'role_id' => '1',
                'menu_id' => '499',
                'created_at' => '2024-01-23 22:15:59',
                'updated_at' => '2024-01-23 22:15:59',
            ),
            25 => 
            array (
                'id' => '559',
                'role_id' => '1',
                'menu_id' => '500',
                'created_at' => '2024-01-23 22:16:26',
                'updated_at' => '2024-01-23 22:16:26',
            ),
            26 => 
            array (
                'id' => '560',
                'role_id' => '1',
                'menu_id' => '346',
                'created_at' => '2024-01-23 22:21:46',
                'updated_at' => '2024-01-23 22:21:46',
            ),
            27 => 
            array (
                'id' => '561',
                'role_id' => '1',
                'menu_id' => '502',
                'created_at' => '2024-03-12 20:57:41',
                'updated_at' => '2024-03-12 20:57:41',
            ),
            28 => 
            array (
                'id' => '563',
                'role_id' => '1',
                'menu_id' => '503',
                'created_at' => '2024-03-13 20:52:24',
                'updated_at' => '2024-03-13 20:52:24',
            ),
        ));
        
        
    }
}