<?php

namespace App\Http\Controllers\Admin\BusinessMatching;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix());

        $setting = (object)[
            'dibuka' => setting_get('bm.penilaian.dibuka', false),
            'display_max' => setting_get('bm.display.max', 10),
            'title' => setting_get('bm.penilaian.title', "Selamat datang di tenant <b>__tenant_nama__</b>."),
            'sub_title' => setting_get('bm.penilaian.sub_title', "Formulir penilaian pengunjung."),
            'terima_kasih' => setting_get('bm.penilaian.terima_kasih', "Terima kasih kak __pengunjung_nama__ 😊."),
        ];

        $view = path_view('pages.admin.bm.setting');
        $data = compact('page_attr', 'view', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function simpan(Request $request)
    {
        setting_set('bm.penilaian.dibuka', $request->dibuka == 1);
        setting_set('bm.display.max', $request->display_max);
        setting_set('bm.penilaian.title', $request->title);
        setting_set('bm.penilaian.sub_title', $request->sub_title);
        setting_set('bm.penilaian.terima_kasih', $request->terima_kasih);
        return response()->json();
    }
}
