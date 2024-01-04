<?php

namespace App\Http\Controllers\Admin\Latsar\Kurasi;

use App\Http\Controllers\Controller;
use App\Models\Address\Province;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class Tahapan1Controller extends Controller
{
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return PesertaDaftar::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = PesertaDaftar::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $provinces = Province::orderBy('name')->get();

        $view = path_view('pages.admin.latsar.kurasi.tahapan1');
        $data = compact('page_attr', 'view', 'provinces', 'angkatans', 'latsars');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function peserta_select2(Request $request)
    {
        try {
            $model = Peserta::select(['id', DB::raw("concat(nama, ' | ', email) as text")])
                ->whereRaw("(`nama` like '%$request->search%' or `email` like '%$request->search%')")
                ->orderBy('nama')
                ->limit(10);

            $result = $model->get()->toArray();
            if ($request->with_empty) {
                $result = array_merge([['id' => '', 'text' => 'Semua Peserta']], $result);
            }

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function kurasi_lolos(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) continue;
                $this->kurasi_lolos_action($daftar);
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

    private function kurasi_lolos_action(PesertaDaftar $daftar)
    {
        // $peserta_origin = $daftar->peserta;

        // simpan pendaftar
        $daftar->status = $daftar->status == 2 ? 0 : $daftar->status;
        $daftar->kurasi_tahapan = $daftar->kurasi_tahapan > 1 ? $daftar->kurasi_tahapan : 2;
        $daftar->status_catatan = null;
        $daftar->save();

        // simpan peserta
        // $cek = LatsarPeserta::where('latsar_id', $daftar->latsar_id)
        //     ->where('peserta_id', $daftar->peserta_id)
        //     ->where('angkatan', $daftar->angkatan)->count();
        // if ($cek < 1) {
        //     $lulus = new LatsarPeserta();
        //     $lulus->latsar_id  = $daftar->latsar_id;
        //     $lulus->peserta_id  = $daftar->peserta_id;
        //     $lulus->angkatan  = $daftar->angkatan;
        //     $lulus->save();

        //     // simpan di peserta pusat
        //     $peserta_origin->kurasi_pernah_lulus = 1;
        //     $peserta_origin->kurasi_angkatan = $daftar->angkatan;
        //     $peserta_origin->kurasi_latsar = $daftar->latsar->nama;
        //     $peserta_origin->save();
        // }

        return $daftar;
    }

    public function kurasi_usia(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) continue;
                $this->kurasi_usia_action($daftar);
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

    private function kurasi_usia_action(PesertaDaftar $daftar)
    {
        $min_usia = setting_get('latsar.pendaftaran.usia.min', 16);
        $max_usia = setting_get('latsar.pendaftaran.usia.max', 30);
        $peserta = $daftar->peserta;
        $usia_peserta = $peserta->usia_saat_daftar;
        if ($usia_peserta < $min_usia || $usia_peserta > $max_usia) {
            $this->kurasi_tidak_lolos_action($daftar, 'Tidak Lolos Usia');
        }
        return $peserta;
    }

    public function kurasi_tidak_lolos(Request $request)
    {
        try {
            $catatan = $request->catatan;
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) continue;
                $this->kurasi_tidak_lolos_action($daftar, $catatan);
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

    private function kurasi_tidak_lolos_action(PesertaDaftar $daftar, $catatan)
    {
        // simpan pendaftar
        $daftar->status = 2;
        $daftar->status_catatan = $catatan;
        $daftar->kurasi_tahapan = 1;
        $daftar->save();

        // delete
        $tahapan2Controller = new Tahapan2Controller();
        $tahapan2Controller->kurasi_delete_peserta_lolos($daftar);

        return true;
    }

    public function upload_foto(Request $request)
    {
        $peserta = Peserta::findOrFail($request->peserta_id);
        DB::beginTransaction();
        $image_folder = Peserta::image_folder;
        if ($image = $request->file('ktp_file')) {
            $foto = '';
            $foto = "KTP-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(storage_path('peserta'), $foto);

            // delete foto
            // $old_file = file_exists("peserta/$peserta->ktp_file");
            // if (file_exists($old_file)) delete_file($old_file);

            // save foto
            $peserta->ktp_file = $foto;
        }

        if ($image = $request->file('kk_file')) {
            $foto = '';
            $foto = "KK-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(storage_path('peserta'), $foto);

            // delete foto
            // $old_file = file_exists("peserta/$peserta->kk_file");
            // if (file_exists($old_file)) delete_file($old_file);

            // save foto
            $peserta->kk_file = $foto;
        }

        if ($image = $request->file('domisili_file')) {
            $foto = '';
            $foto = "Domisili-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(storage_path('peserta'), $foto);

            // delete foto
            // $old_file = file_exists("peserta/$peserta->domisili_file");
            // if (file_exists($old_file)) delete_file($old_file);
            // save foto
            $peserta->domisili_file = $foto;
        }

        if ($image = $request->file('produk')) {
            $foto = '';
            $foto = "Produk-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($image_folder), $foto);

            // delete foto
            // if ($peserta->produk) {
            //     $path = public_path("$image_folder/$peserta->produk");
            //     delete_file($path);
            // }
            // save foto
            $peserta->produk = $foto;
        }

        $peserta->save();
        $peserta->ktp_file_link = $peserta->ktpFileUrl();
        $peserta->kk_file_link = $peserta->kkFileUrl();
        $peserta->domisili_file_link = $peserta->domisiliFileUrl();
        $peserta->produk_link = $peserta->produkFileUrl();

        DB::commit();

        return response()->json($peserta);
    }

    public function simpan_domisili(Request $request)
    {
        $peserta = Peserta::findOrFail($request->peserta_id);
        $peserta->domisili = $request->domisili;
        $peserta->save();
        return response()->json($peserta);
    }

    public function simpan_whatsapp(Request $request)
    {
        $peserta = Peserta::findOrFail($request->peserta_id);
        $peserta->no_whatsapp = $request->whatsapp;
        $peserta->save();
        return response()->json($peserta);
    }

    public static function export(Request $request)
    {
        return PesertaDaftar::export($request);
    }
}
