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
use App\Models\LandingPage\ClientGalery;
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
            'datas' => ClientProject::with('client')->orderBy('date', 'desc')->get(),
        ];

        // Galery ======================================================================
        $galerys = (object)[
            'datas' => ClientGalery::with('client')->orderBy('date', 'desc')->get(),
        ];

        $data = compact(
            'home',
            'about',
            'service',
            'client',
            'article',
            'contact',
            'projects',
            'galerys',
        );
        $data['compact'] = $data;
        return view('pages.frontend.landing_page.index', $data);
    }

    public function projects()
    {
        return ClientProject::with('client')->orderBy('date', 'desc')->get();
    }
}
