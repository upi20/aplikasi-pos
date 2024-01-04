<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductPayrollManagementTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_payroll_management')->delete();
        
        \DB::table('product_payroll_management')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'HRIS',
                'slug' => 'hris',
                'deskripsi' => '<h3 style="text-align: center;">An integrated HRIS system for effective payroll managements, giving you ease in handling attendence monitoring and payroll calculation</h3>
<h4 style="text-align: center;"><strong>100%</strong></h4>
<h4 style="text-align: center;"><strong>Accuracy</strong></h4>',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 03:57:33',
                'updated_at' => '2023-11-27 07:14:48',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Support',
                'slug' => 'support',
                'deskripsi' => '<h4 class="contract-text text-center" style="text-align: center;"><strong>Through our Payroll Managements service, you just need to let us know the requirements, and our dedicated Comben team will manage all the task, including:</strong></h4>
<div class="contract-text text-center">
<h4 style="text-align: center;">Attendence Reconcilation</h4>
<h4 style="text-align: center;">Payroll Calculation</h4>
<h4 style="text-align: center;">Salary Disbursement</h4>
</div>
<h4 class="contract-title text-center mt-0" style="text-align: center;"><strong>100%</strong></h4>
<h4 class="contract-title text-center mt-0" style="text-align: center;"><strong>On-Time Rate</strong></h4>',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 03:58:17',
                'updated_at' => '2023-11-27 07:15:44',
            ),
        ));
        
        
    }
}