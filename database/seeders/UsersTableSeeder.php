<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => '1',
                'name' => 'Isep Lutpi Nur',
                'email' => 'iseplutpinur7@gmail.com',
                'foto' => '2023112101045331.png',
                'username' => NULL,
                'email_verified_at' => NULL,
                'password' => '$2y$10$BTr5Z2GLOHACHdCf5csiUOWzvfcPKTFkOhvHi5zyxJF9FF7oGJd.u',
                'active' => '1',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'remember_token' => 'yvFDYxftMaTHlPetAvpLAnW1q7MgxS6I2OI3RnfAIsfvlLp4xJtGTsCwZJe0',
                'created_at' => NULL,
                'updated_at' => '2023-11-21 01:04:53',
            ),
            1 => 
            array (
                'id' => '2',
                'name' => 'Nana Raolda',
                'email' => 'nanaraoldaa@gmail.com',
                'foto' => NULL,
                'username' => NULL,
                'email_verified_at' => NULL,
                'password' => '$2y$10$00x.Qf49A6VON9dTRfprMOBJhvM0SDqL5.CvqVn0cnmHD53istnKK',
                'active' => '1',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'remember_token' => NULL,
                'created_at' => '2023-11-24 13:43:02',
                'updated_at' => '2023-11-24 13:43:02',
            ),
            2 => 
            array (
                'id' => '3',
                'name' => 'Siti Rahmawati',
                'email' => 'sitirahmawati2k1@gmail.com',
                'foto' => NULL,
                'username' => NULL,
                'email_verified_at' => NULL,
                'password' => '$2y$10$zCw26VXZ7x3laZSOYFKqUu5vs1UzaPekAP6IDME2XELc5wozkpi6S',
                'active' => '1',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'remember_token' => NULL,
                'created_at' => '2023-11-24 13:43:28',
                'updated_at' => '2023-11-24 13:43:28',
            ),
            3 => 
            array (
                'id' => '4',
                'name' => 'Vertika Aprilolita',
                'email' => 'vertika.aprilolita@gmail.com',
                'foto' => NULL,
                'username' => NULL,
                'email_verified_at' => NULL,
                'password' => '$2y$10$fpcpWuky.GLhiAevspygr.r5jC2hMXhigY0fJeCyc5FoTCkTpYI1q',
                'active' => '1',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'remember_token' => NULL,
                'created_at' => '2023-11-24 13:43:55',
                'updated_at' => '2023-11-24 13:43:55',
            ),
            4 => 
            array (
                'id' => '5',
                'name' => 'Gilang Sanjaya',
                'email' => 'gilangsanjaya27@gmail.com',
                'foto' => NULL,
                'username' => NULL,
                'email_verified_at' => NULL,
                'password' => '$2y$10$rSiwVoKJcNgIzOnso9aMMeyyIleGjfXlhrTyvhUe7Q.uGMxRqXsOK',
                'active' => '1',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'remember_token' => NULL,
                'created_at' => '2023-11-24 13:44:28',
                'updated_at' => '2023-11-24 13:44:28',
            ),
        ));
        
        
    }
}