<?php

namespace App\Http\Controllers\Admin\TNC;

use App\Helpers\Summernote;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TNCController extends Controller
{
    private $key = 'tnc';
    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.tnc');
        $data = compact('page_attr', 'view', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update(Request $request)
    {
        $detail = Summernote::insertWithoutEmoticon($request->tnc, '/upload/tnc', '');
        setting_set('tnc.html', $detail->html, true);
        setting_set('tnc.title', $request->title, true);
        return response()->json();
    }

    public function getSetting()
    {
        return (object)[
            'title' => setting_get("$this->key.title", db: true),
            'html' => setting_get("$this->key.html", db: true),
        ];
    }
}
