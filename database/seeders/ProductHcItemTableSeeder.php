<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductHcItemTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_hc_item')->delete();
        
        \DB::table('product_hc_item')->insert(array (
            0 => 
            array (
                'id' => 1,
                'hc_id' => 2,
                'urutan' => 0,
                'nama' => 'Project brief',
                'created_at' => '2023-11-27 04:19:53',
                'updated_at' => '2023-11-27 04:19:53',
            ),
            1 => 
            array (
                'id' => 2,
                'hc_id' => 2,
                'urutan' => 1,
                'nama' => 'Rules & Requlations KPI',
                'created_at' => '2023-11-27 04:19:53',
                'updated_at' => '2023-11-27 04:19:53',
            ),
            2 => 
            array (
                'id' => 3,
                'hc_id' => 2,
                'urutan' => 2,
                'nama' => 'and Other onboarding needs',
                'created_at' => '2023-11-27 04:19:53',
                'updated_at' => '2023-11-27 04:19:53',
            ),
            3 => 
            array (
                'id' => 7,
                'hc_id' => 4,
                'urutan' => 0,
                'nama' => 'Payslip',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
            4 => 
            array (
                'id' => 8,
                'hc_id' => 4,
                'urutan' => 1,
                'nama' => 'Salary',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
            5 => 
            array (
                'id' => 9,
                'hc_id' => 4,
                'urutan' => 2,
                'nama' => 'BPJS',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
            6 => 
            array (
                'id' => 10,
                'hc_id' => 4,
                'urutan' => 3,
                'nama' => 'Rules & Regulations',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
            7 => 
            array (
                'id' => 11,
                'hc_id' => 4,
                'urutan' => 4,
                'nama' => 'etc',
                'created_at' => '2023-11-27 04:21:18',
                'updated_at' => '2023-11-27 04:21:18',
            ),
            8 => 
            array (
                'id' => 12,
                'hc_id' => 3,
                'urutan' => 0,
                'nama' => 'Monitoring',
                'created_at' => '2023-12-05 15:35:49',
                'updated_at' => '2023-12-05 15:35:49',
            ),
            9 => 
            array (
                'id' => 13,
                'hc_id' => 3,
                'urutan' => 1,
                'nama' => 'Reporting',
                'created_at' => '2023-12-05 15:35:49',
                'updated_at' => '2023-12-05 15:35:49',
            ),
            10 => 
            array (
                'id' => 14,
                'hc_id' => 3,
                'urutan' => 2,
                'nama' => 'Outbond follow-up to the worker',
                'created_at' => '2023-12-05 15:35:49',
                'updated_at' => '2023-12-05 15:35:49',
            ),
        ));
        
        
    }
}