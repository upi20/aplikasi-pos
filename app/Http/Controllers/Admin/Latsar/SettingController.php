<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix());
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();

        $setting = (object)[
            'usia_min' => setting_get('latsar.pendaftaran.usia.min'),
            'usia_max' => setting_get('latsar.pendaftaran.usia.max'),
            'angkatan' => setting_get('latsar.pendaftaran.angkatan'),
            'latsar_id' => setting_get('latsar.pendaftaran.latsar_id'),
            'pengumuman' => setting_get('latsar.pendaftaran.pengumuman'),
        ];

        $view = path_view('pages.admin.latsar.setting');
        $data = compact('page_attr', 'view', 'latsars', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function simpan(Request $request)
    {
        setting_set('latsar.pendaftaran.pengumuman', $request->pengumuman !== null);
        setting_set('latsar.pendaftaran.usia.min', $request->usia_min);
        setting_set('latsar.pendaftaran.usia.max', $request->usia_max);
        setting_set('latsar.pendaftaran.angkatan', $request->angkatan);
        setting_set('latsar.pendaftaran.latsar_id', $request->latsar_id);
        return response()->json();
    }
}
