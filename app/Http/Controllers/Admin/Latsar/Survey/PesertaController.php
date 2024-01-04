<?php

namespace App\Http\Controllers\Admin\Latsar\Survey;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Survey\Kegiatan;
use App\Models\Latsar\Survey\Peserta;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\Survey\Jawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    public function index(Request $request, Kegiatan $kegiatan)
    {
        $request->merge([
            'kegiatan_id' => $kegiatan->id,
            'latsar_id' => $kegiatan->latsar_id,
            'angkatan' => $kegiatan->angkatan,
        ]);

        $datatable = Peserta::datatable($request);
        $page_attr = adminBreadcumb(h_prefix(param: 'kegiatan', min: 2), isChild: true, title: 'Hasil Survey');
        $page_attr['navigation'] = h_prefix(param: 'kegiatan', min: 2);
        $view = path_view('pages.admin.latsar.survey.hasil');
        $data = compact('page_attr', 'view', 'kegiatan', 'datatable');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function format(Request $request, Kegiatan $kegiatan)
    {
        $request->merge([
            'kegiatan_id' => $kegiatan->id,
            'latsar_id' => $kegiatan->latsar_id,
            'angkatan' => $kegiatan->angkatan,
        ]);

        return Peserta::format($request, $kegiatan);
    }
}
