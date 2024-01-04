<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductSolutionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_solutions')->delete();
        
        \DB::table('product_solutions')->insert(array (
            0 => 
            array (
                'id' => 1,
                'urutan' => 1,
                'nama' => 'Field Marketing Managements',
                'slug' => 'field-marketing-managements',
                'deskripsi' => 'Have your sales strategy and operations executed the way you want it',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 14:10:45',
                'updated_at' => '2023-11-24 14:10:45',
            ),
            1 => 
            array (
                'id' => 2,
                'urutan' => 2,
                'nama' => 'Research Managements',
                'slug' => 'research-managements',
                'deskripsi' => 'Know your customers better, gain insight, and build better products through our offerings that range from product development research to brand strategies and planning',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 14:11:23',
                'updated_at' => '2023-11-24 14:11:23',
            ),
            2 => 
            array (
                'id' => 3,
                'urutan' => 3,
                'nama' => 'Customers experience Management',
                'slug' => 'customers-experience-management',
                'deskripsi' => 'Improve your customer experience, our experts will manage the interaction and deliver wonderfull experiences to your customers in evey interaction',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 14:12:10',
                'updated_at' => '2023-11-24 14:12:10',
            ),
            3 => 
            array (
                'id' => 4,
                'urutan' => 4,
                'nama' => 'Crowdsource Management',
                'slug' => 'crowdsource-management',
                'deskripsi' => 'Scaliing up the word of mouth marketing, utilise the crowd to get more people know your business. Our platform combined with the mass influencers are ready to facilitate you to get massive people learning about your product.',
                'tampilkan' => 'Ya',
                'created_at' => '2023-11-24 14:12:58',
                'updated_at' => '2023-12-04 16:29:16',
            ),
        ));
        
        
    }
}