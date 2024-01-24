<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tracker;
use App\Models\Home\Client;
use App\Models\Home\Service;
use App\Models\Home\Support;
use App\Models\Home\Testimonial;
use App\Models\Home\Journey;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Home\ClientController;
use App\Http\Controllers\Admin\Home\ContributionController;
use App\Http\Controllers\Admin\Home\HeroController;
use App\Http\Controllers\Admin\Home\JourneyController;
use App\Http\Controllers\Admin\Home\NetworkController;
use App\Http\Controllers\Admin\Home\ServiceController;
use App\Http\Controllers\Admin\Home\SupportController;
use App\Http\Controllers\Admin\Home\TestimonialController;

use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        Tracker::hit();


        // Hero =========================================================================
        $hero = (array)(new HeroController())->getSetting();
        $hero['intro'] = (array) $hero['intro'];

        // Support ======================================================================
        $support = (object)[
            'setting' => (new SupportController())->getSetting(),
            'datas' => Support::getFeViewData(),
        ];

        // Network ======================================================================
        $network = (array)(new NetworkController())->getSetting();

        // Service ======================================================================
        $service = (object)[
            'setting' => (new ServiceController())->getSetting(),
            'datas' => Service::getFeViewData(),
        ];

        // Testimonial ==================================================================
        $testimonial = (object)[
            'setting' => (new TestimonialController())->getSetting(),
            'datas' => Testimonial::getFeViewData(),
        ];

        // Client =======================================================================
        $client = (object)[
            'setting' => (new ClientController())->getSetting(),
            'datas' => Client::getFeViewData(),
        ];

        // Journey =======================================================================
        $journey = (object)[
            'setting' => (new JourneyController())->getSetting(),
            'datas' => Journey::getFeViewData(),
        ];

        // Contribution =======================================================================
        $contribution = (object)[
            'setting' => (new ContributionController())->getSetting(),
        ];

        $clients = Client::getFeViewData();

        $data = compact(
            'hero',
            'support',
            'network',
            'client',
            'clients',
            'testimonial',
            'service',
            'journey',
            'contribution',
        );
        $data['compact'] = $data;
        return view('pages.frontend.landing_page.index', $data);
    }
    
    public function index2(Request $request)
    {
        Tracker::hit();

        $page_attr = [
            'title' => 'Career',
            'navigation' => 'home',
        ];

        // Hero =========================================================================
        $hero = (array)(new HeroController())->getSetting();
        $hero['intro'] = (array) $hero['intro'];

        // Support ======================================================================
        $support = (object)[
            'setting' => (new SupportController())->getSetting(),
            'datas' => Support::getFeViewData(),
        ];

        // Network ======================================================================
        $network = (array)(new NetworkController())->getSetting();

        // Service ======================================================================
        $service = (object)[
            'setting' => (new ServiceController())->getSetting(),
            'datas' => Service::getFeViewData(),
        ];

        // Testimonial ==================================================================
        $testimonial = (object)[
            'setting' => (new TestimonialController())->getSetting(),
            'datas' => Testimonial::getFeViewData(),
        ];

        // Client =======================================================================
        $client = (object)[
            'setting' => (new ClientController())->getSetting(),
            'datas' => Client::getFeViewData(),
        ];

        // Journey =======================================================================
        $journey = (object)[
            'setting' => (new JourneyController())->getSetting(),
            'datas' => Journey::getFeViewData(),
        ];

        // Contribution =======================================================================
        $contribution = (object)[
            'setting' => (new ContributionController())->getSetting(),
        ];

        $data = compact(
            'page_attr',
            'hero',
            'support',
            'network',
            'client',
            'testimonial',
            'service',
            'journey',
            'contribution',
        );
        $data['compact'] = $data;
        return view('pages.frontend.home.index', $data);
    }

    public function contribution(Request $request)
    {
        return (new ContributionController())->insert($request);
    }
}
