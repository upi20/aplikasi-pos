<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tracker;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\LandingPage\AboutController;
use App\Http\Controllers\Admin\LandingPage\ArticleController;
use App\Http\Controllers\Admin\LandingPage\ClientController;
use App\Http\Controllers\Admin\LandingPage\ContactController;
use App\Http\Controllers\Admin\LandingPage\HeroController;
use App\Http\Controllers\Admin\LandingPage\ServiceController;
use App\Models\LandingPage\Article;
use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientProject;
use App\Models\LandingPage\Service;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        Tracker::hit();

        // Home =========================================================================
        $home = (object)[
            'setting' => (new HeroController())->getSetting(),
        ];

        // About US =====================================================================
        $about = (object)[
            'setting' => (new AboutController())->getSetting(),
        ];

        // Service ======================================================================
        $service = (object)[
            'setting' => (new ServiceController())->getSetting(),
            'datas' => Service::getFeViewData(),
        ];

        // Client =======================================================================
        $client = (object)[
            'setting' => (new ClientController())->getSetting(),
            'datas' => Client::getFeViewData()->map(function ($query) {
                $query->foto_link = $query->fotoUrl();
                return $query;
            }),
        ];

        // Article ======================================================================
        $article = (object)[
            'setting' => (new ArticleController())->getSetting(),
            'datas' => Article::getFeViewData(),
        ];

        // Contact =======================================================================
        $contact = (new ContactController())->getSetting();

        // Projects ======================================================================
        $projects = (object)[
            'datas' => $this->projects(),
        ];

        $data = compact(
            'home',
            'about',
            'service',
            'client',
            'article',
            'contact',
            'projects',
        );
        $data['compact'] = $data;
        return view('pages.frontend.landing_page.index', $data);
    }

    public function projects()
    {
        return [
            0 => [
                'id' => 2,
                'client_id' => 1,
                'urutan' => 1,
                'title' => 'NIGHT ROAD RACE',
                'slug' => 'djarum-night-road-race',
                'foto' => 'djarum-night-road-race20240124011513.png',
                'created_at' => '2024-01-23T18:15:13.000000Z',
                'updated_at' => '2024-01-23T18:15:13.000000Z',
                'foto_url' => '/upload/landing_page/client/project/djarum-night-road-race20240124011513.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 1,
                    'urutan' => 1,
                    'title' => 'Djarum',
                    'slug' => 'djarum',
                    'foto' => 'djarum20240121150255.png',
                    'created_at' => '2024-01-21T08:02:55.000000Z',
                    'updated_at' => '2024-01-21T08:02:55.000000Z',
                    'foto_link' => '/upload/landing_page/client/djarum20240121150255.png',
                ],
            ],
            1 => [
                'id' => 3,
                'client_id' => 1,
                'urutan' => 2,
                'title' => 'PLAY THE SILENCE',
                'slug' => 'djarum-play-the-silence',
                'foto' => 'djarum-play-the-silence20240124011535.png',
                'created_at' => '2024-01-23T18:15:35.000000Z',
                'updated_at' => '2024-01-23T18:15:35.000000Z',
                'foto_url' => '/upload/landing_page/client/project/djarum-play-the-silence20240124011535.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 1,
                    'urutan' => 1,
                    'title' => 'Djarum',
                    'slug' => 'djarum',
                    'foto' => 'djarum20240121150255.png',
                    'created_at' => '2024-01-21T08:02:55.000000Z',
                    'updated_at' => '2024-01-21T08:02:55.000000Z',
                    'foto_link' => '/upload/landing_page/client/djarum20240121150255.png',
                ],
            ],
            2 => [
                'id' => 4,
                'client_id' => 2,
                'urutan' => 1,
                'title' => 'Trans 7 Nonton Bareng Superbike Wrold Championship',
                'slug' => 'trans-7-trans-7-nonton-bareng-superbike-wrold-championship',
                'foto' => 'trans-7-nonton-bareng-superbike-wrold-championship20240124011633.png',
                'created_at' => '2024-01-23T18:16:33.000000Z',
                'updated_at' => '2024-01-23T18:19:04.000000Z',
                'foto_url' => '/upload/landing_page/client/project/trans-7-nonton-bareng-superbike-wrold-championship20240124011633.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 2,
                    'urutan' => 2,
                    'title' => 'Trans 7',
                    'slug' => 'trans-7',
                    'foto' => 'trans-720240124001204.png',
                    'created_at' => '2024-01-23T17:12:04.000000Z',
                    'updated_at' => '2024-01-23T17:12:04.000000Z',
                    'foto_link' => '/upload/landing_page/client/trans-720240124001204.png',
                ],
            ],
            3 => [
                'id' => 5,
                'client_id' => 2,
                'urutan' => 2,
                'title' => 'Amazing Run Trans 7',
                'slug' => 'trans-7-amazing-run-trans-7',
                'foto' => 'trans-7-amazing-run-trans-720240124011654.png',
                'created_at' => '2024-01-23T18:16:54.000000Z',
                'updated_at' => '2024-01-23T18:19:04.000000Z',
                'foto_url' => '/upload/landing_page/client/project/trans-7-amazing-run-trans-720240124011654.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 2,
                    'urutan' => 2,
                    'title' => 'Trans 7',
                    'slug' => 'trans-7',
                    'foto' => 'trans-720240124001204.png',
                    'created_at' => '2024-01-23T17:12:04.000000Z',
                    'updated_at' => '2024-01-23T17:12:04.000000Z',
                    'foto_link' => '/upload/landing_page/client/trans-720240124001204.png',
                ],
            ],
            4 => [
                'id' => 6,
                'client_id' => 3,
                'urutan' => 1,
                'title' => 'NET. Goes To You',
                'slug' => 'net-net-goes-to-you',
                'foto' => 'net-net-goes-to-you20240124011743.png',
                'created_at' => '2024-01-23T18:17:43.000000Z',
                'updated_at' => '2024-01-23T18:19:14.000000Z',
                'foto_url' => '/upload/landing_page/client/project/net-net-goes-to-you20240124011743.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 3,
                    'urutan' => 3,
                    'title' => 'Net.',
                    'slug' => 'net',
                    'foto' => 'net20240124003616.png',
                    'created_at' => '2024-01-23T17:19:45.000000Z',
                    'updated_at' => '2024-01-23T17:36:16.000000Z',
                    'foto_link' => '/upload/landing_page/client/net20240124003616.png',
                ],
            ],
            5 => [
                'id' => 7,
                'client_id' => 4,
                'urutan' => 1,
                'title' => 'Exhibition Launching Kawasaki Z250',
                'slug' => 'kawasaki-exhibition-launching-kawasaki-z250',
                'foto' => 'kawasaki-exhibition-launching-kawasaki-z25020240124011817.png',
                'created_at' => '2024-01-23T18:18:17.000000Z',
                'updated_at' => '2024-01-23T18:18:48.000000Z',
                'foto_url' => '/upload/landing_page/client/project/kawasaki-exhibition-launching-kawasaki-z25020240124011817.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 4,
                    'urutan' => 4,
                    'title' => 'Kawasaki',
                    'slug' => 'kawasaki',
                    'foto' => 'kawasaki20240124002230.png',
                    'created_at' => '2024-01-23T17:22:30.000000Z',
                    'updated_at' => '2024-01-23T17:22:30.000000Z',
                    'foto_link' => '/upload/landing_page/client/kawasaki20240124002230.png',
                ],
            ],
            6 => [
                'id' => 8,
                'client_id' => 4,
                'urutan' => 2,
                'title' => 'Kawasaki Fun Adventure Seri 2 - 8',
                'slug' => 'kawasaki-kawasaki-fun-adventure-seri-2-8',
                'foto' => 'kawasaki-kawasaki-fun-adventure-seri-2-820240124011840.png',
                'created_at' => '2024-01-23T18:18:40.000000Z',
                'updated_at' => '2024-01-23T18:18:48.000000Z',
                'foto_url' => '/upload/landing_page/client/project/kawasaki-kawasaki-fun-adventure-seri-2-820240124011840.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 4,
                    'urutan' => 4,
                    'title' => 'Kawasaki',
                    'slug' => 'kawasaki',
                    'foto' => 'kawasaki20240124002230.png',
                    'created_at' => '2024-01-23T17:22:30.000000Z',
                    'updated_at' => '2024-01-23T17:22:30.000000Z',
                    'foto_link' => '/upload/landing_page/client/kawasaki20240124002230.png',
                ],
            ],
            7 => [
                'id' => 9,
                'client_id' => 5,
                'urutan' => 1,
                'title' => '3 WINNERS',
                'slug' => 'tri-3-winners',
                'foto' => 'tri-3-winners20240124012022.png',
                'created_at' => '2024-01-23T18:20:22.000000Z',
                'updated_at' => '2024-01-23T18:20:22.000000Z',
                'foto_url' => '/upload/landing_page/client/project/tri-3-winners20240124012022.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 5,
                    'urutan' => 5,
                    'title' => 'Tri',
                    'slug' => 'tri',
                    'foto' => 'tri20240124002249.png',
                    'created_at' => '2024-01-23T17:22:49.000000Z',
                    'updated_at' => '2024-01-23T17:22:49.000000Z',
                    'foto_link' => '/upload/landing_page/client/tri20240124002249.png',
                ],
            ],
            8 => [
                'id' => 10,
                'client_id' => 5,
                'urutan' => 2,
                'title' => 'SOUND OF TRI',
                'slug' => 'tri-sound-of-tri',
                'foto' => 'tri-sound-of-tri20240124012037.png',
                'created_at' => '2024-01-23T18:20:37.000000Z',
                'updated_at' => '2024-01-23T18:20:37.000000Z',
                'foto_url' => '/upload/landing_page/client/project/tri-sound-of-tri20240124012037.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 5,
                    'urutan' => 5,
                    'title' => 'Tri',
                    'slug' => 'tri',
                    'foto' => 'tri20240124002249.png',
                    'created_at' => '2024-01-23T17:22:49.000000Z',
                    'updated_at' => '2024-01-23T17:22:49.000000Z',
                    'foto_link' => '/upload/landing_page/client/tri20240124002249.png',
                ],
            ],
            9 => [
                'id' => 11,
                'client_id' => 5,
                'urutan' => 3,
                'title' => 'Tri NTL 3030 (road show)',
                'slug' => 'tri-tri-ntl-3030-road-show',
                'foto' => 'tri-tri-ntl-3030-road-show20240124012102.png',
                'created_at' => '2024-01-23T18:21:02.000000Z',
                'updated_at' => '2024-01-23T18:21:02.000000Z',
                'foto_url' => '/upload/landing_page/client/project/tri-tri-ntl-3030-road-show20240124012102.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 5,
                    'urutan' => 5,
                    'title' => 'Tri',
                    'slug' => 'tri',
                    'foto' => 'tri20240124002249.png',
                    'created_at' => '2024-01-23T17:22:49.000000Z',
                    'updated_at' => '2024-01-23T17:22:49.000000Z',
                    'foto_link' => '/upload/landing_page/client/tri20240124002249.png',
                ],
            ],
            10 => [
                'id' => 12,
                'client_id' => 6,
                'urutan' => 1,
                'title' => 'Launching JF Wet Wipes',
                'slug' => 'galenium-launching-jf-wet-wipes',
                'foto' => 'galenium-launching-jf-wet-wipes20240124012138.png',
                'created_at' => '2024-01-23T18:21:38.000000Z',
                'updated_at' => '2024-01-23T18:21:38.000000Z',
                'foto_url' => '/upload/landing_page/client/project/galenium-launching-jf-wet-wipes20240124012138.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 6,
                    'urutan' => 6,
                    'title' => 'Galenium',
                    'slug' => 'galenium',
                    'foto' => 'galenium20240124002300.png',
                    'created_at' => '2024-01-23T17:23:00.000000Z',
                    'updated_at' => '2024-01-23T17:23:00.000000Z',
                    'foto_link' => '/upload/landing_page/client/galenium20240124002300.png',
                ],
            ],
            11 => [
                'id' => 13,
                'client_id' => 8,
                'urutan' => 1,
                'title' => 'National Sales Marketing 2011',
                'slug' => 'bayer-national-sales-marketing-2011',
                'foto' => 'bayer-national-sales-marketing-201120240124012255.png',
                'created_at' => '2024-01-23T18:22:55.000000Z',
                'updated_at' => '2024-01-23T18:22:55.000000Z',
                'foto_url' => '/upload/landing_page/client/project/bayer-national-sales-marketing-201120240124012255.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 8,
                    'urutan' => 8,
                    'title' => 'Bayer',
                    'slug' => 'bayer',
                    'foto' => 'bayer20240124002351.png',
                    'created_at' => '2024-01-23T17:23:51.000000Z',
                    'updated_at' => '2024-01-23T17:23:51.000000Z',
                    'foto_link' => '/upload/landing_page/client/bayer20240124002351.png',
                ],
            ],
            12 => [
                'id' => 14,
                'client_id' => 9,
                'urutan' => 1,
                'title' => 'Factory Launching (Nike Kids)',
                'slug' => 'pouyen-factory-launching-nike-kids',
                'foto' => 'pouyen-factory-launching-nike-kids20240124012332.png',
                'created_at' => '2024-01-23T18:23:32.000000Z',
                'updated_at' => '2024-01-23T18:23:32.000000Z',
                'foto_url' => '/upload/landing_page/client/project/pouyen-factory-launching-nike-kids20240124012332.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 9,
                    'urutan' => 9,
                    'title' => 'Pouyen',
                    'slug' => 'pouyen',
                    'foto' => 'pouyen20240124002408.png',
                    'created_at' => '2024-01-23T17:24:08.000000Z',
                    'updated_at' => '2024-01-23T17:24:08.000000Z',
                    'foto_link' => '/upload/landing_page/client/pouyen20240124002408.png',
                ],
            ],
            13 => [
                'id' => 15,
                'client_id' => 10,
                'urutan' => 1,
                'title' => 'PT. Showa Indonesia',
                'slug' => 'showa-pt-showa-indonesia',
                'foto' => 'showa-pt-showa-indonesia20240124012508.png',
                'created_at' => '2024-01-23T18:25:08.000000Z',
                'updated_at' => '2024-01-23T18:25:08.000000Z',
                'foto_url' => '/upload/landing_page/client/project/showa-pt-showa-indonesia20240124012508.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 10,
                    'urutan' => 10,
                    'title' => 'Showa',
                    'slug' => 'showa',
                    'foto' => 'showa20240124002426.png',
                    'created_at' => '2024-01-23T17:24:26.000000Z',
                    'updated_at' => '2024-01-23T17:24:26.000000Z',
                    'foto_link' => '/upload/landing_page/client/showa20240124002426.png',
                ],
            ],
            14 => [
                'id' => 16,
                'client_id' => 12,
                'urutan' => 1,
                'title' => 'Launching Hotel Harris',
                'slug' => 'harris-hotel-launching-hotel-harris',
                'foto' => 'harris-hotel-launching-hotel-harris20240124012548.png',
                'created_at' => '2024-01-23T18:25:48.000000Z',
                'updated_at' => '2024-01-23T18:25:48.000000Z',
                'foto_url' => '/upload/landing_page/client/project/harris-hotel-launching-hotel-harris20240124012548.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 12,
                    'urutan' => 12,
                    'title' => 'Harris Hotel',
                    'slug' => 'harris-hotel',
                    'foto' => 'harris-hotel20240124002448.png',
                    'created_at' => '2024-01-23T17:24:48.000000Z',
                    'updated_at' => '2024-01-23T17:24:48.000000Z',
                    'foto_link' => '/upload/landing_page/client/harris-hotel20240124002448.png',
                ],
            ],
            15 => [
                'id' => 17,
                'client_id' => 13,
                'urutan' => 1,
                'title' => 'DIGITAL COOPERATIVE TRANSFORMATION',
                'slug' => 'kemenkop-ukm-digital-cooperative-transformation',
                'foto' => 'kemenkop-ukm-digital-cooperative-transformation20240124012612.png',
                'created_at' => '2024-01-23T18:26:12.000000Z',
                'updated_at' => '2024-01-23T18:26:12.000000Z',
                'foto_url' => '/upload/landing_page/client/project/kemenkop-ukm-digital-cooperative-transformation20240124012612.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 13,
                    'urutan' => 13,
                    'title' => 'Kemenkop UKM',
                    'slug' => 'kemenkop-ukm',
                    'foto' => 'kemenkop-ukm20240124003117.png',
                    'created_at' => '2024-01-23T17:24:59.000000Z',
                    'updated_at' => '2024-01-23T17:31:17.000000Z',
                    'foto_link' => '/upload/landing_page/client/kemenkop-ukm20240124003117.png',
                ],
            ],
            16 => [
                'id' => 18,
                'client_id' => 13,
                'urutan' => 2,
                'title' => 'Peresmian PLUT',
                'slug' => 'kemenkop-ukm-peresmian-plut',
                'foto' => 'kemenkop-ukm-peresmian-plut20240124012627.png',
                'created_at' => '2024-01-23T18:26:27.000000Z',
                'updated_at' => '2024-01-23T18:26:27.000000Z',
                'foto_url' => '/upload/landing_page/client/project/kemenkop-ukm-peresmian-plut20240124012627.png',
                'venue'=> 'PLAZA BANDUNG SUPERMALL',
                'audience'=> '500 Person Flow',
                'content'=> "LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS",
                'talent'=>"WINDA & EMIL URBANS
DIVA'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS",
                'client' => [
                    'id' => 13,
                    'urutan' => 13,
                    'title' => 'Kemenkop UKM',
                    'slug' => 'kemenkop-ukm',
                    'foto' => 'kemenkop-ukm20240124003117.png',
                    'created_at' => '2024-01-23T17:24:59.000000Z',
                    'updated_at' => '2024-01-23T17:31:17.000000Z',
                    'foto_link' => '/upload/landing_page/client/kemenkop-ukm20240124003117.png',
                ],
            ],
        ];
    }
}
