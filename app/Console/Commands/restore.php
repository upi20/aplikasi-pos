<?php

namespace App\Console\Commands;

use App\Models\Artikel\Artikel;
use App\Models\Artikel\Kategori;
use App\Models\Artikel\KategoriArtikel;
use App\Models\Artikel\Tag;
use App\Models\Artikel\TagArtikel;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Contact\FAQ;
use App\Models\Contact\ListContact;
use App\Models\Contact\Message;
use App\Models\Galeri;
use App\Models\Home\Testimonial;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Menu\Admin as MenuAdmin;
use App\Models\Menu\Frontend as MenuFrontend;
use App\Models\Pendaftaran;
use App\Models\Pendaftaran\GForm;
use App\Models\Peserta;
use App\Models\Portfolio\Item as PortfolioItem;
use App\Models\Portfolio\Kategori as PortfolioKategori;
use App\Models\Portfolio\Portfolio;
use App\Models\Portfolio\SubKategori as PortfolioSubKategori;
use App\Models\RoleHasMenu;
use App\Models\Setting\HomeSlider;
use App\Models\SocialMedia;
use App\Models\Tracker;
use App\Models\TrackerIPDetail;
use App\Models\Utility\HariBesarNasional;
use App\Models\Utility\NotifAdminAtas;
use App\Models\Utility\NotifDepanAtas;
use Illuminate\Console\Command;

use App\Models\SPK\SAW\Alternatif as SPK_SAW_Alternatif;
use App\Models\SPK\SAW\AlternatifNilai as SPK_SAW_AlternatifNilai;
use App\Models\SPK\SAW\Kriteria as SPK_SAW_Kriteria;
use App\Models\SPK\SAW\SAW as SPK_SAW;

use App\Models\SPK\WP\Alternatif as SPK_WP_Alternatif;
use App\Models\SPK\WP\AlternatifNilai as SPK_WP_AlternatifNilai;
use App\Models\SPK\WP\Kriteria as SPK_WP_Kriteria;
use App\Models\SPK\WP\WP as SPK_WP;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class restore extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:restore {type=all} {--roll=1}  {--seed=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore from ';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $arg_type = $this->argument('type');
        $opt_roll = $this->option('roll');
        $opt_seed = $this->option('seed');
        $lists = [
            'latsar' => [
                'classes' => [
                    LatsarPeserta::class,
                    PesertaDaftar::class,
                    Peserta::class,
                    Latsar::class,
                ],
                'before' => function () {
                    // $tableNames = config('permission.table_names');
                    // // delete users with roles
                    // $pesertas = Peserta::all();

                    // $total = $pesertas->count();
                    // foreach ($pesertas as $k => $peserta) {
                    //     // delete user
                    //     $user = User::find($peserta->user_id);

                    //     // delete role
                    //     $roles = DB::table($tableNames['model_has_roles'])->where('model_id', $user->id)->delete();
                    //     $userDelete = $user->delete();
                    //     $presen =  ($k / $total) * 100;
                    //     echo "$roles - $userDelete | $k of $total | $presen %" . PHP_EOL;
                    // }
                },
                'after' => function () {
                    // Peserta::import();
                },
            ]
        ];

        foreach ($lists as $k => $v) {
            $list = $arg_type == 'all' ? $lists[$k] : ($k == $arg_type ? $v : null);
            if (is_null($list)) continue;

            if (isset($list['before'])) {
                if (is_callable($list['before'])) $list['before']();
            }

            if ($opt_roll) {
                // delete
                foreach ($list['classes'] as $cls) {
                    $migration = $cls::migration;
                    $cmd = "php artisan migrate:rollback --path=/database/migrations/$migration.php --force";
                    echo $cmd . PHP_EOL;
                    echo shell_exec($cmd);
                }

                // create
                foreach (array_reverse($list['classes']) as $cls) {
                    $migration = $cls::migration;
                    $cmd = "php artisan migrate --path=/database/migrations/$migration.php --force";
                    echo $cmd . PHP_EOL;
                    echo shell_exec($cmd);
                }
            }

            if ($opt_seed) {
                foreach ($list['classes'] as $cls) {
                    $seeder = $cls::seeder;
                    $cmd = "php artisan db:seed --class=$seeder --force";
                    echo $cmd . PHP_EOL;
                    echo shell_exec($cmd);
                }
            }

            if (isset($list['after'])) {
                if (is_callable($list['after'])) $list['after']();
            }
        }

        return 1;
    }
}
