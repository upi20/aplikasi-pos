<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tracker;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\LandingPage\AboutController;
use App\Http\Controllers\Admin\LandingPage\ArticleController;
use App\Http\Controllers\Admin\LandingPage\ClientController;
use App\Http\Controllers\Admin\LandingPage\ContactController;
use App\Http\Controllers\Admin\LandingPage\FormController;
use App\Http\Controllers\Admin\LandingPage\HeroController;
use App\Http\Controllers\Admin\LandingPage\ServiceController;
use App\Models\LandingPage\Article;
use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientGalery;
use App\Models\LandingPage\ClientProject;
use App\Models\LandingPage\Form;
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
            'datas' => ClientProject::getFeViewData(),
        ];

        // Galery ======================================================================
        $galerys = (object)[
            'datas' => ClientGalery::getFeViewData(),
        ];
        
        // Form
        $form = (object)[
            'setting' => (new FormController())->getSetting(),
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
            'form',
        );
        $data['compact'] = $data;
        return view('pages.frontend.landing_page.index', $data);
    }

    public function projects()
    {
        return ClientProject::getFeViewData();
    }

    public function contact(Request $request)
    {
        $form = new Form();
        $form->name = $request->name;
        $form->email = $request->email;
        $form->phone_number = $request->phone_number;
        $form->save();

        return response()->json();
    }
}
