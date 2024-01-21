<?php

namespace App\Console\Commands;

// important


use App\Models\Menu\Admin as MenuAdmin;
use App\Models\Menu\Frontend as MenuFrontend;
use App\Models\RoleHasMenu;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Models\Utility\HariBesarNasional;
use App\Models\Utility\NotifAdminAtas;
use App\Models\Utility\NotifDepanAtas;
use App\Models\Versioning;

// career
use App\Models\Home\Contribution;
use App\Models\Home\Journey;
use App\Models\Home\JourneyItem;
// use App\Models\Home\Service;
use App\Models\Home\ServiceItem;
use App\Models\Home\Support;
use App\Models\Home\SupportItem;
use App\Models\Home\Testimonial;

// product
use App\Models\Product\AvailableFor;
use App\Models\Product\ContractManagement;
use App\Models\Product\HeadcountManagement;
use App\Models\Product\HeadcountManagementItem;
use App\Models\Product\Methodology;
use App\Models\Product\MethodologyItem;
use App\Models\Product\PayrollManagement;
use App\Models\Product\RecruitmentProcess;
use App\Models\Product\Solution;
use App\Models\Product\SolutionItem;
use App\Models\Product\Tools;
use App\Models\Product\ToolsItem;

// industry
use App\Models\Industry\Industry;

// Artikel
use App\Models\Artikel\Artikel;
use App\Models\Artikel\Kategori;
use App\Models\Artikel\KategoriArtikel;
use App\Models\Artikel\Tag;
use App\Models\Artikel\TagArtikel;
use App\Models\Contact\ListContact;
use App\Models\Contact\Message;
use App\Models\FooterLinkList;
use Illuminate\Console\Command;


// landing page
use App\Models\LandingPage\Service;
use App\Models\LandingPage\Article;
use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientProject;

class backup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:backup {type=all} {--current=1}  {--users=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup database using iseed';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $tableNames = config('permission.table_names');
        $is_windows = strtolower(PHP_SHLIB_SUFFIX) === 'dll';

        $win_parse = function ($str) use ($is_windows) {
            return str_replace(['\\', '/'], ($is_windows ? '\\' : '/'), $str);
        };

        $root = dirname(__FILE__);
        $root = "$root/../../..";
        $arg_type = $this->argument('type');
        $opt_users = $this->option('users');
        // backup migrasi database sebelumnya
        if ($this->option('current') == 1) {
            // pindahkan folder dulu
            $folder_parent = $win_parse("$root/backup");
            $folder_backup = $win_parse("$folder_parent/" . date('Y-m-d'));

            if (!file_exists("$folder_parent")) echo shell_exec("mkdir $folder_parent");
            if (!file_exists($folder_backup)) echo shell_exec("mkdir $folder_backup");
            $copy = $is_windows ? 'copy' : 'cp -R';
            shell_exec($win_parse("$copy $root/database/seeders/* $folder_backup"));

            echo 'Berhasil backup data sebelumnya' . PHP_EOL;
        }

        $tables =  [
            // 'artikel' => [
            //     Artikel::tableName,
            //     Tag::tableName,
            //     Kategori::tableName,
            //     TagArtikel::tableName,
            //     KategoriArtikel::tableName,
            // ],
            // 'frontend' => [
            //     SocialMedia::tableName,
            //     FooterLinkList::tableName,
            // ],
            // 'permissions' => [
            //     $tableNames['roles'],
            //     $tableNames['permissions'],
            //     $tableNames['model_has_permissions'],
            //     $tableNames['model_has_roles'],
            //     $tableNames['role_has_permissions'],
            //     MenuAdmin::tableName,
            //     RoleHasMenu::tableName,
            //     MenuFrontend::tableName,
            // ],
            // 'utility' => [
            //     NotifDepanAtas::tableName,
            //     NotifAdminAtas::tableName,
            //     HariBesarNasional::tableName,
            //     Versioning::tableName,
            //     Setting::tableName,
            // ],
            // 'contact' => [
            //     ListContact::tableName,
            //     Message::tableName,
            // ],
            // 'home' => [
            //     Testimonial::tableName,
            //     Support::tableName,
            //     SupportItem::tableName,
            //     ServiceItem::tableName,
            //     Journey::tableName,
            //     JourneyItem::tableName,
            //     Contribution::tableName,
            // ],
            // 'product' => [
            //     RecruitmentProcess::tableName,
            //     Methodology::tableName,
            //     MethodologyItem::tableName,
            //     Tools::tableName,
            //     ToolsItem::tableName,
            //     ContractManagement::tableName,
            //     AvailableFor::tableName,
            //     HeadcountManagement::tableName,
            //     HeadcountManagementItem::tableName,
            //     PayrollManagement::tableName,
            //     Solution::tableName,
            //     SolutionItem::tableName,
            // ],
            // 'industry' => [
            //     Industry::tableName,
            // ],
            'landingpage' => [
                Article::tableName,
                Service::tableName,
                Client::tableName,
                ClientProject::tableName,
            ],
        ];
        if ($opt_users == 1 || $arg_type == 'users') echo shell_exec('php artisan iseed users --force --chunksize=100');
        foreach ($tables as $k => $t) {
            $type = $arg_type == 'all' ? $tables[$k] : ($k == $arg_type ? $t : []);
            foreach ($type as $table) {
                echo shell_exec('php artisan iseed ' . $table . ' --force --chunksize=100');
            }

            if (in_array($arg_type, $t)) {
                echo shell_exec('php artisan iseed ' . $arg_type . ' --force --chunksize=100');
            }
        }
        return 1;
    }
}
