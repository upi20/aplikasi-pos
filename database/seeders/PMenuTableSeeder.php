<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PMenuTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('p_menu')->delete();
        
        \DB::table('p_menu')->insert(array (
            0 => 
            array (
                'id' => '345',
                'parent_id' => NULL,
                'title' => 'Dashboard',
                'icon' => 'fas fa-tachometer-alt',
                'route' => 'admin.dashboard',
                'sequence' => '1',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2023-04-18 05:36:59',
            ),
            1 => 
            array (
                'id' => '346',
                'parent_id' => NULL,
                'title' => 'Manajemen Pengguna',
                'icon' => 'fas fa-users',
                'route' => 'admin.user',
                'sequence' => '20',
                'active' => '0',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            2 => 
            array (
                'id' => '361',
                'parent_id' => NULL,
                'title' => 'Menu Management',
                'icon' => 'fas fa-stream',
                'route' => NULL,
                'sequence' => '21',
                'active' => '0',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            3 => 
            array (
                'id' => '367',
                'parent_id' => NULL,
                'title' => 'User Access',
                'icon' => 'fas fa-user-check',
                'route' => NULL,
                'sequence' => '24',
                'active' => '0',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            4 => 
            array (
                'id' => '368',
                'parent_id' => '367',
                'title' => 'Permission',
                'icon' => NULL,
                'route' => 'admin.user_access.permission',
                'sequence' => '25',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            5 => 
            array (
                'id' => '369',
                'parent_id' => '367',
                'title' => 'Role',
                'icon' => NULL,
                'route' => 'admin.user_access.role',
                'sequence' => '26',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            6 => 
            array (
                'id' => '373',
                'parent_id' => NULL,
                'title' => 'Profile',
                'icon' => 'fas fa-user',
                'route' => 'admin.profile',
                'sequence' => '27',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-05 23:50:28',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            7 => 
            array (
                'id' => '386',
                'parent_id' => NULL,
                'title' => 'Logout',
                'icon' => 'fas fa-sign-out-alt',
                'route' => 'logout',
                'sequence' => '29',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-05 23:54:09',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            8 => 
            array (
                'id' => '393',
                'parent_id' => NULL,
                'title' => 'Peralatan',
                'icon' => 'fas fa-tools',
                'route' => NULL,
                'sequence' => '16',
                'active' => '0',
                'type' => '1',
                'created_at' => '2022-08-08 22:41:26',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            9 => 
            array (
                'id' => '394',
                'parent_id' => '393',
                'title' => 'Notifikasi Depan',
                'icon' => NULL,
                'route' => 'admin.utility.notif_depan_atas',
                'sequence' => '18',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-08 22:41:53',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            10 => 
            array (
                'id' => '397',
                'parent_id' => NULL,
                'title' => 'Pengaturan',
                'icon' => 'fas fa-wrench',
                'route' => NULL,
                'sequence' => '12',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-14 21:10:57',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            11 => 
            array (
                'id' => '398',
                'parent_id' => '397',
                'title' => 'Informasi Admin',
                'icon' => NULL,
                'route' => 'admin.setting.admin',
                'sequence' => '13',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-14 21:11:42',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            12 => 
            array (
                'id' => '399',
                'parent_id' => '397',
                'title' => 'Informasi Depan',
                'icon' => NULL,
                'route' => 'admin.setting.front',
                'sequence' => '14',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-14 21:52:45',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            13 => 
            array (
                'id' => '401',
                'parent_id' => '393',
                'title' => 'Hari Besar Nasional',
                'icon' => NULL,
                'route' => 'admin.utility.hari_besar_nasional',
                'sequence' => '19',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-17 21:19:05',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            14 => 
            array (
                'id' => '402',
                'parent_id' => '393',
                'title' => 'Notifikasi Admin',
                'icon' => NULL,
                'route' => 'admin.utility.notif_admin_atas',
                'sequence' => '17',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-18 16:42:00',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            15 => 
            array (
                'id' => '404',
                'parent_id' => '403',
                'title' => 'Anggota',
                'icon' => NULL,
                'route' => 'admin.lapooran.anggota',
                'sequence' => '41',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-18 18:55:08',
                'updated_at' => '2022-08-20 14:04:25',
            ),
            16 => 
            array (
                'id' => '405',
                'parent_id' => '361',
                'title' => 'Admin',
                'icon' => NULL,
                'route' => 'admin.menu.admin',
                'sequence' => '22',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-20 14:12:45',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            17 => 
            array (
                'id' => '406',
                'parent_id' => '361',
                'title' => 'Depan',
                'icon' => NULL,
                'route' => 'admin.menu.frontend',
                'sequence' => '23',
                'active' => '1',
                'type' => '1',
                'created_at' => '2022-08-20 14:16:07',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            18 => 
            array (
                'id' => '411',
                'parent_id' => NULL,
                'title' => 'Menu Lainnya',
                'icon' => NULL,
                'route' => NULL,
                'sequence' => '10',
                'active' => '1',
                'type' => '0',
                'created_at' => '2022-09-15 21:18:04',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            19 => 
            array (
                'id' => '426',
                'parent_id' => NULL,
                'title' => 'Pengunjung',
                'icon' => 'fas fa-desktop',
                'route' => 'admin.vistor',
                'sequence' => '11',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-04-25 10:52:08',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            20 => 
            array (
                'id' => '448',
                'parent_id' => NULL,
                'title' => 'Halaman Utama',
                'icon' => 'fas fa-home',
                'route' => 'home',
                'sequence' => '28',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-06-14 04:57:57',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            21 => 
            array (
                'id' => '494',
                'parent_id' => '397',
                'title' => 'Versioning',
                'icon' => NULL,
                'route' => 'admin.setting.versioning',
                'sequence' => '15',
                'active' => '0',
                'type' => '1',
                'created_at' => '2023-10-09 20:01:48',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            22 => 
            array (
                'id' => '495',
                'parent_id' => NULL,
                'title' => 'Home',
                'icon' => 'fas fa-home',
                'route' => 'admin.landing_page.home',
                'sequence' => '3',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-22 23:24:52',
                'updated_at' => '2024-01-23 22:01:04',
            ),
            23 => 
            array (
                'id' => '496',
                'parent_id' => NULL,
                'title' => 'Landing Page',
                'icon' => NULL,
                'route' => NULL,
                'sequence' => '2',
                'active' => '1',
                'type' => '0',
                'created_at' => '2023-11-22 23:25:09',
                'updated_at' => '2024-01-23 21:59:31',
            ),
            24 => 
            array (
                'id' => '497',
                'parent_id' => NULL,
                'title' => 'Contact',
                'icon' => 'fas fa-phone',
                'route' => 'admin.landing_page.contact',
                'sequence' => '9',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-22 23:26:53',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            25 => 
            array (
                'id' => '499',
                'parent_id' => NULL,
                'title' => 'Service',
                'icon' => 'fab fa-slack',
                'route' => 'admin.landing_page.service',
                'sequence' => '5',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-23 08:34:16',
                'updated_at' => '2024-01-23 22:15:59',
            ),
            26 => 
            array (
                'id' => '500',
                'parent_id' => NULL,
                'title' => 'About',
                'icon' => 'fas fa-file-alt',
                'route' => 'admin.landing_page.about',
                'sequence' => '4',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-23 10:23:08',
                'updated_at' => '2024-01-23 22:16:26',
            ),
            27 => 
            array (
                'id' => '501',
                'parent_id' => NULL,
                'title' => 'Client',
                'icon' => 'fas fa-users',
                'route' => 'admin.landing_page.client',
                'sequence' => '6',
                'active' => '1',
                'type' => '1',
                'created_at' => '2023-11-23 11:20:27',
                'updated_at' => '2024-01-23 22:15:33',
            ),
            28 => 
            array (
                'id' => '502',
                'parent_id' => NULL,
                'title' => 'Article',
                'icon' => 'fas fa-file-alt',
                'route' => 'admin.landing_page.article',
                'sequence' => '8',
                'active' => '0',
                'type' => '1',
                'created_at' => '2023-11-23 15:22:03',
                'updated_at' => '2024-03-12 21:06:36',
            ),
            29 => 
            array (
                'id' => '503',
                'parent_id' => NULL,
                'title' => 'Form',
                'icon' => 'far fa-paper-plane',
                'route' => 'admin.landing_page.form',
                'sequence' => '7',
                'active' => '1',
                'type' => '1',
                'created_at' => '2024-03-12 21:06:29',
                'updated_at' => '2024-03-13 20:52:23',
            ),
        ));
        
        
    }
}