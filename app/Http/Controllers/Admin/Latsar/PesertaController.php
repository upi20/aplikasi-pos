<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use App\Models\Address\Province;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return LatsarPeserta::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = LatsarPeserta::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $provinces = Province::orderBy('name')->get();
        $view = path_view('pages.admin.latsar.peserta');
        $data = compact('page_attr', 'view', 'provinces', 'angkatans', 'latsars');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function pengunduran_diri(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->blokir_catatan = "Mengundurkan diri: $request->catatan";
                $peserta->blokir = 1;
                $peserta->save();
            }
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function pengunduran_diri_batal(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->blokir_catatan = null;
                $peserta->blokir = 0;
                $peserta->save();
            }
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public static function export(Request $request)
    {
        return LatsarPeserta::export($request);
    }
}
