<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomeServiceItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('home_service_item')->delete();
        
        \DB::table('home_service_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'service_id' => 1,
                'urutan' => 1,
                'nama' => 'Document Checking',
                'created_at' => '2023-11-23 15:06:55',
                'updated_at' => '2023-11-23 15:06:55',
            ),
            1 => 
            array (
                'id' => 2,
                'service_id' => 1,
                'urutan' => 2,
                'nama' => 'Aptitude Test',
                'created_at' => '2023-11-23 15:07:02',
                'updated_at' => '2023-11-23 15:07:02',
            ),
            2 => 
            array (
                'id' => 3,
                'service_id' => 1,
                'urutan' => 3,
                'nama' => 'Internal Interview',
                'created_at' => '2023-11-23 15:07:08',
                'updated_at' => '2023-11-23 15:07:08',
            ),
            3 => 
            array (
                'id' => 4,
                'service_id' => 1,
                'urutan' => 4,
                'nama' => 'User Interview Assistance',
                'created_at' => '2023-11-23 15:07:14',
                'updated_at' => '2023-11-23 15:07:14',
            ),
            4 => 
            array (
                'id' => 5,
                'service_id' => 2,
                'urutan' => 1,
                'nama' => 'Contract Creation',
                'created_at' => '2023-11-23 15:07:46',
                'updated_at' => '2023-11-23 15:07:46',
            ),
            5 => 
            array (
                'id' => 6,
                'service_id' => 2,
                'urutan' => 2,
                'nama' => 'Contract Signing',
                'created_at' => '2023-11-23 15:07:52',
                'updated_at' => '2023-11-23 15:07:52',
            ),
            6 => 
            array (
                'id' => 7,
                'service_id' => 2,
                'urutan' => 3,
                'nama' => 'Report to KEMNAKER',
                'created_at' => '2023-11-23 15:07:59',
                'updated_at' => '2023-11-23 15:07:59',
            ),
            7 => 
            array (
                'id' => 8,
                'service_id' => 2,
                'urutan' => 4,
                'nama' => 'Contract Monitoring',
                'created_at' => '2023-11-23 15:08:05',
                'updated_at' => '2023-11-23 15:08:05',
            ),
            8 => 
            array (
                'id' => 9,
                'service_id' => 3,
                'urutan' => 1,
                'nama' => 'Basic Salary & Package',
                'created_at' => '2023-11-23 15:08:18',
                'updated_at' => '2023-11-23 15:08:18',
            ),
            9 => 
            array (
                'id' => 10,
                'service_id' => 3,
                'urutan' => 2,
                'nama' => 'Overview Project Brief & Scope',
                'created_at' => '2023-11-23 15:08:25',
                'updated_at' => '2023-11-23 15:08:25',
            ),
            10 => 
            array (
                'id' => 11,
                'service_id' => 3,
                'urutan' => 3,
                'nama' => 'Attendance Monitoring',
                'created_at' => '2023-11-23 15:08:31',
                'updated_at' => '2023-11-23 15:08:31',
            ),
            11 => 
            array (
                'id' => 12,
                'service_id' => 3,
                'urutan' => 4,
                'nama' => 'Workers Replacement Identification',
                'created_at' => '2023-11-23 15:08:37',
                'updated_at' => '2023-11-23 15:08:37',
            ),
            12 => 
            array (
                'id' => 13,
                'service_id' => 4,
                'urutan' => 1,
                'nama' => 'Attendance Calculation',
                'created_at' => '2023-11-23 15:08:51',
                'updated_at' => '2023-11-23 15:08:51',
            ),
            13 => 
            array (
                'id' => 14,
                'service_id' => 4,
                'urutan' => 2,
                'nama' => 'BPJS - TAX Calculation',
                'created_at' => '2023-11-23 15:08:58',
                'updated_at' => '2023-11-23 15:08:58',
            ),
            14 => 
            array (
                'id' => 15,
                'service_id' => 4,
                'urutan' => 3,
                'nama' => 'Payment Disbursement',
                'created_at' => '2023-11-23 15:09:04',
                'updated_at' => '2023-11-23 15:09:04',
            ),
            15 => 
            array (
                'id' => 16,
                'service_id' => 4,
                'urutan' => 4,
                'nama' => 'Payslip Distribution',
                'created_at' => '2023-11-23 15:09:10',
                'updated_at' => '2023-11-23 15:09:10',
            ),
        ));
        
        
    }
}