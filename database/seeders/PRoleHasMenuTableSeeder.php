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
            ),
            1 => 
            array (
                'id' => 27,
                'role_id' => 1,
                'menu_id' => 406,
                'created_at' => '2023-01-15 14:52:44',
                'updated_at' => '2023-01-15 14:52:44',
            ),
            2 => 
            array (
                'id' => 48,
                'role_id' => 1,
                'menu_id' => 368,
                'created_at' => '2023-01-17 21:46:07',
                'updated_at' => '2023-01-17 21:46:07',
            ),
            3 => 
            array (
                'id' => 49,
                'role_id' => 1,
                'menu_id' => 369,
                'created_at' => '2023-01-17 21:46:13',
                'updated_at' => '2023-01-17 21:46:13',
            ),
            4 => 
            array (
                'id' => 75,
                'role_id' => 1,
                'menu_id' => 363,
                'created_at' => '2023-01-22 17:13:20',
                'updated_at' => '2023-01-22 17:13:20',
            ),
            5 => 
            array (
                'id' => 98,
                'role_id' => 1,
                'menu_id' => 402,
                'created_at' => '2023-01-22 17:14:47',
                'updated_at' => '2023-01-22 17:14:47',
            ),
            6 => 
            array (
                'id' => 100,
                'role_id' => 1,
                'menu_id' => 394,
                'created_at' => '2023-01-22 17:14:55',
                'updated_at' => '2023-01-22 17:14:55',
            ),
            7 => 
            array (
                'id' => 155,
                'role_id' => 1,
                'menu_id' => 398,
                'created_at' => '2023-03-25 00:10:13',
                'updated_at' => '2023-03-25 00:10:13',
            ),
            8 => 
            array (
                'id' => 157,
                'role_id' => 1,
                'menu_id' => 399,
                'created_at' => '2023-03-25 00:10:18',
                'updated_at' => '2023-03-25 00:10:18',
            ),
            9 => 
            array (
                'id' => 159,
                'role_id' => 1,
                'menu_id' => 346,
                'created_at' => '2023-03-25 00:12:04',
                'updated_at' => '2023-03-25 00:12:04',
            ),
            10 => 
            array (
                'id' => 358,
                'role_id' => 1,
                'menu_id' => 401,
                'created_at' => '2023-07-25 12:15:24',
                'updated_at' => '2023-07-25 12:15:24',
            ),
            11 => 
            array (
                'id' => 380,
                'role_id' => 1,
                'menu_id' => 426,
                'created_at' => '2023-07-27 13:34:18',
                'updated_at' => '2023-07-27 13:34:18',
            ),
            12 => 
            array (
                'id' => 381,
                'role_id' => 1,
                'menu_id' => 397,
                'created_at' => '2023-07-27 13:34:36',
                'updated_at' => '2023-07-27 13:34:36',
            ),
            13 => 
            array (
                'id' => 451,
                'role_id' => 1,
                'menu_id' => 345,
                'created_at' => '2023-09-06 18:40:09',
                'updated_at' => '2023-09-06 18:40:09',
            ),
            14 => 
            array (
                'id' => 470,
                'role_id' => 1,
                'menu_id' => 448,
                'created_at' => '2023-09-06 18:45:00',
                'updated_at' => '2023-09-06 18:45:00',
            ),
            15 => 
            array (
                'id' => 477,
                'role_id' => 1,
                'menu_id' => 411,
                'created_at' => '2023-09-06 18:45:17',
                'updated_at' => '2023-09-06 18:45:17',
            ),
            16 => 
            array (
                'id' => 479,
                'role_id' => 1,
                'menu_id' => 373,
                'created_at' => '2023-09-06 18:45:42',
                'updated_at' => '2023-09-06 18:45:42',
            ),
            17 => 
            array (
                'id' => 481,
                'role_id' => 1,
                'menu_id' => 386,
                'created_at' => '2023-09-06 18:48:38',
                'updated_at' => '2023-09-06 18:48:38',
            ),
            18 => 
            array (
                'id' => 507,
                'role_id' => 1,
                'menu_id' => 361,
                'created_at' => '2023-11-21 17:10:26',
                'updated_at' => '2023-11-21 17:10:26',
            ),
            19 => 
            array (
                'id' => 508,
                'role_id' => 1,
                'menu_id' => 367,
                'created_at' => '2023-11-21 17:10:35',
                'updated_at' => '2023-11-21 17:10:35',
            ),
            20 => 
            array (
                'id' => 510,
                'role_id' => 1,
                'menu_id' => 496,
                'created_at' => '2023-11-22 23:25:09',
                'updated_at' => '2023-11-22 23:25:09',
            ),
            21 => 
            array (
                'id' => 511,
                'role_id' => 1,
                'menu_id' => 497,
                'created_at' => '2023-11-22 23:26:53',
                'updated_at' => '2023-11-22 23:26:53',
            ),
            22 => 
            array (
                'id' => 512,
                'role_id' => 1,
                'menu_id' => 498,
                'created_at' => '2023-11-23 00:39:25',
                'updated_at' => '2023-11-23 00:39:25',
            ),
            23 => 
            array (
                'id' => 513,
                'role_id' => 1,
                'menu_id' => 499,
                'created_at' => '2023-11-23 08:34:16',
                'updated_at' => '2023-11-23 08:34:16',
            ),
            24 => 
            array (
                'id' => 514,
                'role_id' => 1,
                'menu_id' => 500,
                'created_at' => '2023-11-23 10:23:08',
                'updated_at' => '2023-11-23 10:23:08',
            ),
            25 => 
            array (
                'id' => 515,
                'role_id' => 1,
                'menu_id' => 501,
                'created_at' => '2023-11-23 11:20:27',
                'updated_at' => '2023-11-23 11:20:27',
            ),
            26 => 
            array (
                'id' => 516,
                'role_id' => 1,
                'menu_id' => 502,
                'created_at' => '2023-11-23 15:22:03',
                'updated_at' => '2023-11-23 15:22:03',
            ),
            27 => 
            array (
                'id' => 517,
                'role_id' => 1,
                'menu_id' => 503,
                'created_at' => '2023-11-23 19:39:11',
                'updated_at' => '2023-11-23 19:39:11',
            ),
            28 => 
            array (
                'id' => 518,
                'role_id' => 1,
                'menu_id' => 504,
                'created_at' => '2023-11-23 20:58:53',
                'updated_at' => '2023-11-23 20:58:53',
            ),
            29 => 
            array (
                'id' => 520,
                'role_id' => 1,
                'menu_id' => 506,
                'created_at' => '2023-11-24 13:00:47',
                'updated_at' => '2023-11-24 13:00:47',
            ),
            30 => 
            array (
                'id' => 521,
                'role_id' => 1,
                'menu_id' => 507,
                'created_at' => '2023-11-24 13:37:59',
                'updated_at' => '2023-11-24 13:37:59',
            ),
            31 => 
            array (
                'id' => 522,
                'role_id' => 1,
                'menu_id' => 508,
                'created_at' => '2023-11-24 14:14:27',
                'updated_at' => '2023-11-24 14:14:27',
            ),
            32 => 
            array (
                'id' => 523,
                'role_id' => 1,
                'menu_id' => 351,
                'created_at' => '2023-11-25 22:56:50',
                'updated_at' => '2023-11-25 22:56:50',
            ),
            33 => 
            array (
                'id' => 525,
                'role_id' => 1,
                'menu_id' => 352,
                'created_at' => '2023-11-25 22:57:12',
                'updated_at' => '2023-11-25 22:57:12',
            ),
            34 => 
            array (
                'id' => 526,
                'role_id' => 1,
                'menu_id' => 353,
                'created_at' => '2023-11-25 22:57:26',
                'updated_at' => '2023-11-25 22:57:26',
            ),
            35 => 
            array (
                'id' => 527,
                'role_id' => 1,
                'menu_id' => 354,
                'created_at' => '2023-11-25 22:57:37',
                'updated_at' => '2023-11-25 22:57:37',
            ),
            36 => 
            array (
                'id' => 530,
                'role_id' => 1,
                'menu_id' => 409,
                'created_at' => '2023-11-26 00:05:00',
                'updated_at' => '2023-11-26 00:05:00',
            ),
            37 => 
            array (
                'id' => 531,
                'role_id' => 1,
                'menu_id' => 407,
                'created_at' => '2023-11-26 00:05:08',
                'updated_at' => '2023-11-26 00:05:08',
            ),
            38 => 
            array (
                'id' => 532,
                'role_id' => 1,
                'menu_id' => 364,
                'created_at' => '2023-11-26 00:05:17',
                'updated_at' => '2023-11-26 00:05:17',
            ),
            39 => 
            array (
                'id' => 533,
                'role_id' => 1,
                'menu_id' => 509,
                'created_at' => '2023-11-26 16:31:11',
                'updated_at' => '2023-11-26 16:31:11',
            ),
            40 => 
            array (
                'id' => 534,
                'role_id' => 1,
                'menu_id' => 510,
                'created_at' => '2023-11-27 04:48:39',
                'updated_at' => '2023-11-27 04:48:39',
            ),
            41 => 
            array (
                'id' => 535,
                'role_id' => 1,
                'menu_id' => 511,
                'created_at' => '2023-11-27 04:48:55',
                'updated_at' => '2023-11-27 04:48:55',
            ),
            42 => 
            array (
                'id' => 536,
                'role_id' => 1,
                'menu_id' => 512,
                'created_at' => '2023-11-27 04:49:14',
                'updated_at' => '2023-11-27 04:49:14',
            ),
            43 => 
            array (
                'id' => 537,
                'role_id' => 1,
                'menu_id' => 513,
                'created_at' => '2023-11-27 04:49:27',
                'updated_at' => '2023-11-27 04:49:27',
            ),
            44 => 
            array (
                'id' => 538,
                'role_id' => 1,
                'menu_id' => 514,
                'created_at' => '2023-11-27 04:49:41',
                'updated_at' => '2023-11-27 04:49:41',
            ),
            45 => 
            array (
                'id' => 539,
                'role_id' => 1,
                'menu_id' => 515,
                'created_at' => '2023-11-27 04:49:57',
                'updated_at' => '2023-11-27 04:49:57',
            ),
            46 => 
            array (
                'id' => 540,
                'role_id' => 1,
                'menu_id' => 516,
                'created_at' => '2023-11-27 04:50:12',
                'updated_at' => '2023-11-27 04:50:12',
            ),
            47 => 
            array (
                'id' => 541,
                'role_id' => 1,
                'menu_id' => 517,
                'created_at' => '2023-11-27 04:50:27',
                'updated_at' => '2023-11-27 04:50:27',
            ),
            48 => 
            array (
                'id' => 542,
                'role_id' => 1,
                'menu_id' => 494,
                'created_at' => '2023-11-28 02:28:04',
                'updated_at' => '2023-11-28 02:28:04',
            ),
            49 => 
            array (
                'id' => 543,
                'role_id' => 1,
                'menu_id' => 393,
                'created_at' => '2023-11-28 02:28:13',
                'updated_at' => '2023-11-28 02:28:13',
            ),
            50 => 
            array (
                'id' => 544,
                'role_id' => 1,
                'menu_id' => 518,
                'created_at' => '2023-11-28 02:49:59',
                'updated_at' => '2023-11-28 02:49:59',
            ),
            51 => 
            array (
                'id' => 545,
                'role_id' => 1,
                'menu_id' => 505,
                'created_at' => '2023-12-05 19:52:46',
                'updated_at' => '2023-12-05 19:52:46',
            ),
            52 => 
            array (
                'id' => 547,
                'role_id' => 1,
                'menu_id' => 495,
                'created_at' => '2023-12-05 19:57:21',
                'updated_at' => '2023-12-05 19:57:21',
            ),
        ));
        
        
    }
}