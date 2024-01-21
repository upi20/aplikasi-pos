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
        // user
        $this->call(UsersTableSeeder::class);

        // artikel
        $this->call(ArtikelTableSeeder::class);
        $this->call(ArtikelTagTableSeeder::class);
        $this->call(ArtikelKategoriTableSeeder::class);
        $this->call(ArtikelTagItemTableSeeder::class);
        $this->call(ArtikelKategoriItemTableSeeder::class);

        // frontend
        $this->call(SocialMediaTableSeeder::class);

        // permissions
        $this->call(PRolesTableSeeder::class);
        $this->call(PPermissionsTableSeeder::class);
        $this->call(PMenuTableSeeder::class);
        $this->call(PModelHasPermissionsTableSeeder::class);
        $this->call(PModelHasRolesTableSeeder::class);
        $this->call(PRoleHasPermissionsTableSeeder::class);
        $this->call(PRoleHasMenuTableSeeder::class);
        $this->call(PMenuFrontendsTableSeeder::class);

        // utility
        $this->call(NotifAdminAtasTableSeeder::class);
        $this->call(NotifDepanAtasTableSeeder::class);
        $this->call(HariBesarNasionalsTableSeeder::class);

        // contact
        $this->call(ContactListTableSeeder::class);
        $this->call(ContactMessagesTableSeeder::class);
        $this->call(HomeTestimonialsTableSeeder::class);
        $this->call(HomeClientsTableSeeder::class);
        $this->call(HomeSupportsTableSeeder::class);
        $this->call(HomeSupportItemTableSeeder::class);
        $this->call(VersioningTableSeeder::class);
        $this->call(HomeServicesTableSeeder::class);
        $this->call(HomeServiceItemTableSeeder::class);
        $this->call(HomeJourneysTableSeeder::class);
        $this->call(HomeJourneyItemTableSeeder::class);
        $this->call(HomeContributionsTableSeeder::class);
        $this->call(IndustryTableSeeder::class);
        $this->call(ProductSolutionsTableSeeder::class);
        $this->call(ProductSolutionItemTableSeeder::class);
        $this->call(SettingsTableSeeder::class);
        $this->call(ProductRecruitmentProcessesTableSeeder::class);
        $this->call(ProductMethodologiesTableSeeder::class);
        $this->call(HomeMethodologyItemTableSeeder::class);
        $this->call(ProductToolsTableSeeder::class);
        $this->call(ProductToolsItemTableSeeder::class);
        $this->call(ProductContractManagementsTableSeeder::class);
        $this->call(ProductAvailableForsTableSeeder::class);
        $this->call(ProductHcTableSeeder::class);
        $this->call(ProductHcItemTableSeeder::class);
        $this->call(ProductPayrollManagementTableSeeder::class);
        $this->call(FooterLinkListTableSeeder::class);
        $this->call(LandingPageArticlesTableSeeder::class);
        $this->call(LandingPageServicesTableSeeder::class);
        $this->call(LandingPageClientsTableSeeder::class);
        $this->call(LandingPageClientProjectTableSeeder::class);
    }
}
