<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_services')->delete();
        
        \DB::table('home_services')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Recruitment',
                'deskripsi' => 'Our rigorous and tech enabled sreening process allows us to find you suitable candidates within a short amount of time Sourcing',
                'slug' => 'recruitment',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 15:04:12',
                'updated_at' => '2023-11-23 15:04:46',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Contract Management',
                'deskripsi' => 'We will manage your workers\' employment contracts, ensuring a smooth contract- signing process and through documentation',
                'slug' => 'contract-management',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 15:05:53',
                'updated_at' => '2023-11-23 15:05:53',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Headcount Management',
                'deskripsi' => 'Our professional team will onboard your workers, manage attendance records, and have the final report and insight handed to you. Worker Employment Status',
                'slug' => 'headcount-management',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 15:06:06',
                'updated_at' => '2023-11-23 15:06:06',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Payroll Management',
                'deskripsi' => 'We will disburse the payments to your workers based on precise calculation of workers\' compensation and benefit, fully complying with the local regulations. Compensation & Benefit Calculation',
                'slug' => 'payroll-management',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-23 15:06:16',
                'updated_at' => '2023-11-23 15:06:16',
            ),
        ));
        
        
    }
}