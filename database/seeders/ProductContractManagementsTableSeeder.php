<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductContractManagementsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_contract_managements')->delete();
        
        \DB::table('product_contract_managements')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Tools',
                'slug' => 'tools',
                'deskripsi' => 'Integrated tolls to help you keep track of the  workers’ contract, giving you a seamless workers’ contract managements',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:03',
                'updated_at' => '2023-11-27 04:41:03',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Support',
                'slug' => 'support',
                'deskripsi' => 'Sit back and relax. Our dedicated team will help you manage',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:12',
                'updated_at' => '2023-11-27 04:41:12',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Contract Creation',
                'slug' => 'contract-creation',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:19',
                'updated_at' => '2023-11-27 04:41:19',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Contract Distribution',
                'slug' => 'contract-distribution',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:30',
                'updated_at' => '2023-11-27 04:41:30',
            ),
            4 => 
            array (
                'id' => 5,
                'urutan' => 5,
                'nama' => 'Contract Signing',
                'slug' => 'contract-signing',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:37',
                'updated_at' => '2023-11-27 04:41:37',
            ),
            5 => 
            array (
                'id' => 6,
                'urutan' => 6,
                'nama' => 'Report to Disnaker',
                'slug' => 'report-to-disnaker',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:45',
                'updated_at' => '2023-11-27 04:41:45',
            ),
            6 => 
            array (
                'id' => 7,
                'urutan' => 7,
                'nama' => 'Contract Monitoring',
                'slug' => 'contract-monitoring',
                'deskripsi' => NULL,
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-27 04:41:53',
                'updated_at' => '2023-11-27 04:41:53',
            ),
        ));
        
        
    }
}