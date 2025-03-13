<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TTestimonialTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('t_testimonial')->delete();
        
        \DB::table('t_testimonial')->insert(array (
            0 => 
            array (
                'id' => 4257,
                'nama' => 'John Doe',
                'instansi' => 'PAMA',
                'isi' => '<p>Lorem Ipsum</p>',
                'foto' => '20250312092944.png',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 => 
            array (
                'id' => 4258,
                'nama' => 'Jane Doe',
                'instansi' => 'Sucofindo',
                'isi' => '<p>Dolor sit Amet</p>',
                'foto' => '20250312092935.png',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 => 
            array (
                'id' => 4259,
                'nama' => 'Jim Doe',
                'instansi' => 'Antam',
                'isi' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>',
                'foto' => '20250312093045.png',
                'created_by' => 1,
                'updated_by' => 1,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));
        
        
    }
}