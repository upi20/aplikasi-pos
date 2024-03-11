<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LandingPageClientProjectTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('landing_page_client_project')->delete();
        
        \DB::table('landing_page_client_project')->insert(array (
            0 => 
            array (
                'id' => '2',
                'client_id' => '1',
                'urutan' => '1',
                'title' => 'NIGHT ROAD RACE',
                'slug' => 'djarum-night-road-race',
                'foto' => 'djarum-night-road-race20240124011513.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => '2024-03-30',
                'created_at' => '2024-01-24 01:15:13',
                'updated_at' => '2024-03-09 19:01:19',
            ),
            1 => 
            array (
                'id' => '3',
                'client_id' => '1',
                'urutan' => '2',
                'title' => 'PLAY THE SILENCE',
                'slug' => 'djarum-play-the-silence',
                'foto' => 'djarum-play-the-silence20240124011535.png',
                'venue' => 'PLAZA BANDUNG SUPERMALL',
                'audience' => '500 Person Flow',
                'content' => 'LIVE MUSIC
MISS SUPERBIKE CONTEST
MODEREN DANCE COMPETITION
DANCE PERFORMS',
                'talent' => 'WINDA & EMIL URBANS
DIVA\'S PERCUSION
EBITH BEAT A
BLITZ BAND
EWUAL DANCERS',
                'date' => '2024-03-08',
                'created_at' => '2024-01-24 01:15:35',
                'updated_at' => '2024-03-09 19:22:41',
            ),
            2 => 
            array (
                'id' => '4',
                'client_id' => '2',
                'urutan' => '1',
                'title' => 'Trans 7 Nonton Bareng Superbike Wrold Championship',
                'slug' => 'trans-7-trans-7-nonton-bareng-superbike-wrold-championship',
                'foto' => 'trans-7-nonton-bareng-superbike-wrold-championship20240124011633.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:16:33',
                'updated_at' => '2024-01-24 01:19:04',
            ),
            3 => 
            array (
                'id' => '5',
                'client_id' => '2',
                'urutan' => '2',
                'title' => 'Amazing Run Trans 7',
                'slug' => 'trans-7-amazing-run-trans-7',
                'foto' => 'trans-7-amazing-run-trans-720240124011654.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:16:54',
                'updated_at' => '2024-01-24 01:19:04',
            ),
            4 => 
            array (
                'id' => '6',
                'client_id' => '3',
                'urutan' => '1',
                'title' => 'NET. Goes To You',
                'slug' => 'net-net-goes-to-you',
                'foto' => 'net-net-goes-to-you20240124011743.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:17:43',
                'updated_at' => '2024-01-24 01:19:14',
            ),
            5 => 
            array (
                'id' => '7',
                'client_id' => '4',
                'urutan' => '1',
                'title' => 'Exhibition Launching Kawasaki Z250',
                'slug' => 'kawasaki-exhibition-launching-kawasaki-z250',
                'foto' => 'kawasaki-exhibition-launching-kawasaki-z25020240124011817.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:18:17',
                'updated_at' => '2024-01-24 01:18:48',
            ),
            6 => 
            array (
                'id' => '8',
                'client_id' => '4',
                'urutan' => '2',
                'title' => 'Kawasaki Fun Adventure Seri 2 - 8',
                'slug' => 'kawasaki-kawasaki-fun-adventure-seri-2-8',
                'foto' => 'kawasaki-kawasaki-fun-adventure-seri-2-820240124011840.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:18:40',
                'updated_at' => '2024-01-24 01:18:48',
            ),
            7 => 
            array (
                'id' => '9',
                'client_id' => '5',
                'urutan' => '1',
                'title' => '3 WINNERS',
                'slug' => 'tri-3-winners',
                'foto' => 'tri-3-winners20240124012022.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:20:22',
                'updated_at' => '2024-01-24 01:20:22',
            ),
            8 => 
            array (
                'id' => '10',
                'client_id' => '5',
                'urutan' => '2',
                'title' => 'SOUND OF TRI',
                'slug' => 'tri-sound-of-tri',
                'foto' => 'tri-sound-of-tri20240124012037.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:20:37',
                'updated_at' => '2024-01-24 01:20:37',
            ),
            9 => 
            array (
                'id' => '11',
                'client_id' => '5',
                'urutan' => '3',
            'title' => 'Tri NTL 3030 (road show)',
                'slug' => 'tri-tri-ntl-3030-road-show',
                'foto' => 'tri-tri-ntl-3030-road-show20240124012102.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:21:02',
                'updated_at' => '2024-01-24 01:21:02',
            ),
            10 => 
            array (
                'id' => '12',
                'client_id' => '6',
                'urutan' => '1',
                'title' => 'Launching JF Wet Wipes',
                'slug' => 'galenium-launching-jf-wet-wipes',
                'foto' => 'galenium-launching-jf-wet-wipes20240124012138.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:21:38',
                'updated_at' => '2024-01-24 01:21:38',
            ),
            11 => 
            array (
                'id' => '13',
                'client_id' => '8',
                'urutan' => '1',
                'title' => 'National Sales Marketing 2011',
                'slug' => 'bayer-national-sales-marketing-2011',
                'foto' => 'bayer-national-sales-marketing-201120240124012255.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:22:55',
                'updated_at' => '2024-01-24 01:22:55',
            ),
            12 => 
            array (
                'id' => '14',
                'client_id' => '9',
                'urutan' => '1',
            'title' => 'Factory Launching (Nike Kids)',
                'slug' => 'pouyen-factory-launching-nike-kids',
                'foto' => 'pouyen-factory-launching-nike-kids20240124012332.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:23:32',
                'updated_at' => '2024-01-24 01:23:32',
            ),
            13 => 
            array (
                'id' => '15',
                'client_id' => '10',
                'urutan' => '1',
                'title' => 'PT. Showa Indonesia',
                'slug' => 'showa-pt-showa-indonesia',
                'foto' => 'showa-pt-showa-indonesia20240124012508.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:25:08',
                'updated_at' => '2024-01-24 01:25:08',
            ),
            14 => 
            array (
                'id' => '16',
                'client_id' => '12',
                'urutan' => '1',
                'title' => 'Launching Hotel Harris',
                'slug' => 'harris-hotel-launching-hotel-harris',
                'foto' => 'harris-hotel-launching-hotel-harris20240124012548.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:25:48',
                'updated_at' => '2024-01-24 01:25:48',
            ),
            15 => 
            array (
                'id' => '17',
                'client_id' => '13',
                'urutan' => '1',
                'title' => 'DIGITAL COOPERATIVE TRANSFORMATION',
                'slug' => 'kemenkop-ukm-digital-cooperative-transformation',
                'foto' => 'kemenkop-ukm-digital-cooperative-transformation20240124012612.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:26:12',
                'updated_at' => '2024-01-24 01:26:12',
            ),
            16 => 
            array (
                'id' => '18',
                'client_id' => '13',
                'urutan' => '2',
                'title' => 'Peresmian PLUT',
                'slug' => 'kemenkop-ukm-peresmian-plut',
                'foto' => 'kemenkop-ukm-peresmian-plut20240124012627.png',
                'venue' => NULL,
                'audience' => NULL,
                'content' => NULL,
                'talent' => NULL,
                'date' => NULL,
                'created_at' => '2024-01-24 01:26:27',
                'updated_at' => '2024-01-24 01:26:27',
            ),
        ));
        
        
    }
}