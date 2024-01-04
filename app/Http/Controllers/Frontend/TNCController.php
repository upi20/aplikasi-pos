<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\TNC\TNCController as TNCTNCController;
use App\Http\Controllers\Controller;
use App\Models\Tracker;
use Illuminate\Http\Request;

class TNCController extends Controller
{
    public function index(Request $request)
    {
        Tracker::hit();
        $setting = (new TNCTNCController())->getSetting();
        $page_attr = [
            'navigation' => 'tnc',
            'title' => 'Terms and conditions',
        ];

        $data = compact(
            'page_attr',
            'setting',
        );
        $data['compact'] = $data;
        return view('pages.frontend.tnc.index', $data);
    }
}
