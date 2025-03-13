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
                'id' => 26,
                'role_id' => 1,
                'menu_id' => 405,
                'created_at' => '2023-01-15 14:52:15',
                'updated_at' => '2023-01-15 14:52:15',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 27,
                'role_id' => 1,
                'menu_id' => 406,
                'created_at' => '2023-01-15 14:52:44',
                'updated_at' => '2023-01-15 14:52:44',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 48,
                'role_id' => 1,
                'menu_id' => 368,
                'created_at' => '2023-01-17 21:46:07',
                'updated_at' => '2023-01-17 21:46:07',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 49,
                'role_id' => 1,
                'menu_id' => 369,
                'created_at' => '2023-01-17 21:46:13',
                'updated_at' => '2023-01-17 21:46:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 98,
                'role_id' => 1,
                'menu_id' => 402,
                'created_at' => '2023-01-22 17:14:47',
                'updated_at' => '2023-01-22 17:14:47',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 100,
                'role_id' => 1,
                'menu_id' => 394,
                'created_at' => '2023-01-22 17:14:55',
                'updated_at' => '2023-01-22 17:14:55',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 155,
                'role_id' => 1,
                'menu_id' => 398,
                'created_at' => '2023-03-25 00:10:13',
                'updated_at' => '2023-03-25 00:10:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 157,
                'role_id' => 1,
                'menu_id' => 399,
                'created_at' => '2023-03-25 00:10:18',
                'updated_at' => '2023-03-25 00:10:18',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 358,
                'role_id' => 1,
                'menu_id' => 401,
                'created_at' => '2023-07-25 12:15:24',
                'updated_at' => '2023-07-25 12:15:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            9 => 
            array (
                'id' => 380,
                'role_id' => 1,
                'menu_id' => 426,
                'created_at' => '2023-07-27 13:34:18',
                'updated_at' => '2023-07-27 13:34:18',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            10 => 
            array (
                'id' => 381,
                'role_id' => 1,
                'menu_id' => 397,
                'created_at' => '2023-07-27 13:34:36',
                'updated_at' => '2023-07-27 13:34:36',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            11 => 
            array (
                'id' => 451,
                'role_id' => 1,
                'menu_id' => 345,
                'created_at' => '2023-09-06 18:40:09',
                'updated_at' => '2023-09-06 18:40:09',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            12 => 
            array (
                'id' => 470,
                'role_id' => 1,
                'menu_id' => 448,
                'created_at' => '2023-09-06 18:45:00',
                'updated_at' => '2023-09-06 18:45:00',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            13 => 
            array (
                'id' => 477,
                'role_id' => 1,
                'menu_id' => 411,
                'created_at' => '2023-09-06 18:45:17',
                'updated_at' => '2025-03-12 06:50:59',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 06:50:59',
            ),
            14 => 
            array (
                'id' => 479,
                'role_id' => 1,
                'menu_id' => 373,
                'created_at' => '2023-09-06 18:45:42',
                'updated_at' => '2023-09-06 18:45:42',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            15 => 
            array (
                'id' => 481,
                'role_id' => 1,
                'menu_id' => 386,
                'created_at' => '2023-09-06 18:48:38',
                'updated_at' => '2023-09-06 18:48:38',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            16 => 
            array (
                'id' => 507,
                'role_id' => 1,
                'menu_id' => 361,
                'created_at' => '2023-11-21 17:10:26',
                'updated_at' => '2023-11-21 17:10:26',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            17 => 
            array (
                'id' => 508,
                'role_id' => 1,
                'menu_id' => 367,
                'created_at' => '2023-11-21 17:10:35',
                'updated_at' => '2023-11-21 17:10:35',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            18 => 
            array (
                'id' => 542,
                'role_id' => 1,
                'menu_id' => 494,
                'created_at' => '2023-11-28 02:28:04',
                'updated_at' => '2023-11-28 02:28:04',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            19 => 
            array (
                'id' => 543,
                'role_id' => 1,
                'menu_id' => 393,
                'created_at' => '2023-11-28 02:28:13',
                'updated_at' => '2023-11-28 02:28:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            20 => 
            array (
                'id' => 548,
                'role_id' => 1,
                'menu_id' => 496,
                'created_at' => '2024-01-23 21:59:31',
                'updated_at' => '2025-03-12 06:43:20',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 06:43:20',
            ),
            21 => 
            array (
                'id' => 549,
                'role_id' => 1,
                'menu_id' => 495,
                'created_at' => '2024-01-23 22:01:04',
                'updated_at' => '2024-01-23 22:01:04',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            22 => 
            array (
                'id' => 555,
                'role_id' => 1,
                'menu_id' => 497,
                'created_at' => '2024-01-23 22:15:18',
                'updated_at' => '2024-01-23 22:15:18',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            23 => 
            array (
                'id' => 556,
                'role_id' => 1,
                'menu_id' => 501,
                'created_at' => '2024-01-23 22:15:33',
                'updated_at' => '2024-01-23 22:15:33',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            24 => 
            array (
                'id' => 558,
                'role_id' => 1,
                'menu_id' => 499,
                'created_at' => '2024-01-23 22:15:59',
                'updated_at' => '2024-01-23 22:15:59',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            25 => 
            array (
                'id' => 559,
                'role_id' => 1,
                'menu_id' => 500,
                'created_at' => '2024-01-23 22:16:26',
                'updated_at' => '2024-01-23 22:16:26',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            26 => 
            array (
                'id' => 560,
                'role_id' => 1,
                'menu_id' => 346,
                'created_at' => '2024-01-23 22:21:46',
                'updated_at' => '2025-03-12 06:48:57',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 06:48:57',
            ),
            27 => 
            array (
                'id' => 561,
                'role_id' => 1,
                'menu_id' => 502,
                'created_at' => '2024-03-12 20:57:41',
                'updated_at' => '2024-03-12 20:57:41',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            28 => 
            array (
                'id' => 563,
                'role_id' => 1,
                'menu_id' => 503,
                'created_at' => '2024-03-13 20:52:24',
                'updated_at' => '2024-03-13 20:52:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            29 => 
            array (
                'id' => 564,
                'role_id' => 1,
                'menu_id' => 404,
                'created_at' => NULL,
                'updated_at' => NULL,
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            30 => 
            array (
                'id' => 565,
                'role_id' => 1,
                'menu_id' => 496,
                'created_at' => '2025-03-12 06:43:20',
                'updated_at' => '2025-03-12 06:43:20',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            31 => 
            array (
                'id' => 566,
                'role_id' => 1,
                'menu_id' => 504,
                'created_at' => '2025-03-12 06:44:48',
                'updated_at' => '2025-03-12 06:44:48',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            32 => 
            array (
                'id' => 567,
                'role_id' => 1,
                'menu_id' => 505,
                'created_at' => '2025-03-12 06:45:08',
                'updated_at' => '2025-03-12 06:53:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 06:53:13',
            ),
            33 => 
            array (
                'id' => 568,
                'role_id' => 1,
                'menu_id' => 506,
                'created_at' => '2025-03-12 06:45:19',
                'updated_at' => '2025-03-12 07:04:51',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 07:04:51',
            ),
            34 => 
            array (
                'id' => 569,
                'role_id' => 1,
                'menu_id' => 507,
                'created_at' => '2025-03-12 06:45:33',
                'updated_at' => '2025-03-12 07:04:58',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 07:04:58',
            ),
            35 => 
            array (
                'id' => 570,
                'role_id' => 1,
                'menu_id' => 508,
                'created_at' => '2025-03-12 06:46:09',
                'updated_at' => '2025-03-12 06:46:39',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => '2025-03-12 06:46:39',
            ),
            36 => 
            array (
                'id' => 571,
                'role_id' => 1,
                'menu_id' => 508,
                'created_at' => '2025-03-12 06:46:39',
                'updated_at' => '2025-03-12 06:46:39',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            37 => 
            array (
                'id' => 572,
                'role_id' => 1,
                'menu_id' => 509,
                'created_at' => '2025-03-12 06:46:57',
                'updated_at' => '2025-03-12 06:46:57',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            38 => 
            array (
                'id' => 573,
                'role_id' => 1,
                'menu_id' => 510,
                'created_at' => '2025-03-12 06:47:06',
                'updated_at' => '2025-03-12 06:47:06',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            39 => 
            array (
                'id' => 574,
                'role_id' => 1,
                'menu_id' => 511,
                'created_at' => '2025-03-12 06:47:13',
                'updated_at' => '2025-03-12 06:47:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            40 => 
            array (
                'id' => 575,
                'role_id' => 1,
                'menu_id' => 512,
                'created_at' => '2025-03-12 06:47:24',
                'updated_at' => '2025-03-12 06:47:24',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            41 => 
            array (
                'id' => 576,
                'role_id' => 1,
                'menu_id' => 513,
                'created_at' => '2025-03-12 06:48:12',
                'updated_at' => '2025-03-12 06:48:12',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            42 => 
            array (
                'id' => 577,
                'role_id' => 1,
                'menu_id' => 514,
                'created_at' => '2025-03-12 06:48:21',
                'updated_at' => '2025-03-12 06:48:21',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            43 => 
            array (
                'id' => 578,
                'role_id' => 1,
                'menu_id' => 515,
                'created_at' => '2025-03-12 06:48:28',
                'updated_at' => '2025-03-12 06:48:28',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            44 => 
            array (
                'id' => 579,
                'role_id' => 1,
                'menu_id' => 516,
                'created_at' => '2025-03-12 06:48:42',
                'updated_at' => '2025-03-12 06:48:42',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            45 => 
            array (
                'id' => 580,
                'role_id' => 1,
                'menu_id' => 346,
                'created_at' => '2025-03-12 06:48:57',
                'updated_at' => '2025-03-12 06:48:57',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            46 => 
            array (
                'id' => 581,
                'role_id' => 1,
                'menu_id' => 411,
                'created_at' => '2025-03-12 06:50:59',
                'updated_at' => '2025-03-12 06:50:59',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            47 => 
            array (
                'id' => 582,
                'role_id' => 1,
                'menu_id' => 505,
                'created_at' => '2025-03-12 06:53:13',
                'updated_at' => '2025-03-12 06:53:13',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            48 => 
            array (
                'id' => 583,
                'role_id' => 1,
                'menu_id' => 506,
                'created_at' => '2025-03-12 07:04:51',
                'updated_at' => '2025-03-12 07:04:51',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
            49 => 
            array (
                'id' => 584,
                'role_id' => 1,
                'menu_id' => 507,
                'created_at' => '2025-03-12 07:04:58',
                'updated_at' => '2025-03-12 07:04:58',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}