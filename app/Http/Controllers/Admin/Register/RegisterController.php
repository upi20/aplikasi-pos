<?php

namespace App\Http\Controllers\Admin\Register;

use App\Helpers\Summernote;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    private $key = 'register';
    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.register');
        $data = compact('page_attr', 'view', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update(Request $request)
    {
        $detail = Summernote::insertWithoutEmoticon($request->register, '/upload/register', '');
        setting_set("$this->key.title", $request->title, db: true);
        setting_set("$this->key.html", $detail->html, db: true);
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
