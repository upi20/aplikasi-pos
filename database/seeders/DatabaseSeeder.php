<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(UsersTableSeeder::class);
        $this->call(PRolesTableSeeder::class);
        $this->call(PPermissionsTableSeeder::class);
        $this->call(PModelHasPermissionsTableSeeder::class);
        $this->call(PModelHasRolesTableSeeder::class);
        $this->call(PRoleHasPermissionsTableSeeder::class);
        $this->call(PMenuTableSeeder::class);
        $this->call(PRoleHasMenuTableSeeder::class);
        $this->call(PosMenuSeeder::class);
        $this->call(PosMasterDataSeeder::class);
        $this->call(PMenuFrontendsTableSeeder::class);
        $this->call(NotifDepanAtasTableSeeder::class);
        $this->call(NotifAdminAtasTableSeeder::class);
        $this->call(SettingsTableSeeder::class);
        $this->call(LandingPageArticlesTableSeeder::class);
        $this->call(LandingPageServicesTableSeeder::class);
        $this->call(LandingPageClientsTableSeeder::class);
        $this->call(LandingPageClientProjectTableSeeder::class);
        $this->call(LandingPageClientGaleryTableSeeder::class);
        $this->call(LandingPageFormTableSeeder::class);
        $this->call(TArtikelTableSeeder::class);
        $this->call(TSaranTableSeeder::class);
        $this->call(TRegistrasiTableSeeder::class);
        $this->call(TSejarahTableSeeder::class);
        $this->call(TTestimonialTableSeeder::class);
    }
}
