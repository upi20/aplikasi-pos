<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel\Artikel;
use App\Models\Contact\Message;
use App\Models\Home\Contribution;
use App\Models\Tracker;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total_artikel = Artikel::count();
        $total_pesan = Message::count();
        $total_contribution = Contribution::count();

        $page_attr = adminBreadcumb(h_prefix(), addDashboard: false);

        $view = path_view('pages.admin.dashboard');
        $data = compact(
            'total_contribution',
            'total_artikel',
            'total_pesan',
            'page_attr',
            'view',
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function vistor_counter(Request $request)
    {
        $start = $request->start;
        $end = $request->end;
        $vistor = Tracker::selectRaw("sum(hits) as value, date as title")
            ->whereBetween('date', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        $result['vistors'] = $vistor;

        $platform = Tracker::selectRaw("ifnull(platform, 'Tidak diketahui') as title, sum(hits) as value")
            ->whereBetween('date', [$start, $end])
            ->groupBy('title')->get();
        $result['platforms'] = $platform;

        $browser = Tracker::selectRaw("ifnull(browser, 'Tidak diketahui') as title, sum(hits) as value")
            ->whereBetween('date', [$start, $end])
            ->groupBy('title')->get();
        $result['browsers'] = $browser;

        return $result;
    }
}
