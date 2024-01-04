<?php

namespace App\Http\Controllers\Admin\Latsar\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Absensi\Kegiatan;
use App\Models\Latsar\Keaktifan\Kegiatan as KeaktifanKegiatan;
use App\Models\Latsar\Kuis\Kegiatan as KuisKegiatan;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class KegiatanController extends Controller
{
    private $validate_model = [
        'latsar_id' => ['required', 'integer'],
        'angkatan' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'tanggal' => ['required', 'date'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Kegiatan::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = Kegiatan::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.absensi.kegiatan');
        $data = compact('page_attr', 'view', 'latsars', 'angkatans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Kegiatan();
            $model->key = Kegiatan::makeKey();
            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->save();

            // buat data lain
            if ($request->kuis) {
                $kuis = new KuisKegiatan();
                $kuis->latsar_id = $request->latsar_id;
                $kuis->angkatan = $request->angkatan;
                $kuis->nama = $request->nama;
                $kuis->tanggal = $request->tanggal;
                $kuis->save();
            }

            if ($request->tugas) {
                $tugas = new KeaktifanKegiatan();
                $tugas->latsar_id = $request->latsar_id;
                $tugas->angkatan = $request->angkatan;
                $tugas->nama = $request->nama;
                $tugas->tanggal = $request->tanggal;
                $tugas->save();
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

    public function update(Request $request): mixed
    {
        try {
            $model = Kegiatan::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Kegiatan $model): mixed
    {
        try {
            $model->delete();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete_bulk(Request $request): mixed
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Kegiatan::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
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

    public function find(Request $request)
    {
        return Kegiatan::findOrFail($request->id);
    }

    public function barcode(Request $request, Kegiatan $absensi): mixed
    {
        if ($request->foto == '1') return $this->barcode_dwonload($absensi);

        $key = $absensi->key;
        $route = route('peserta.absensi.checkin', $absensi->key);
        $path = storage_path("absensi/qr/{$key}.png");

        $title = $absensi->nama;
        qrc_generate($route, save: true, save_path: $path);

        $data['qr_path'] = $path;
        $data['title'] = $title;
        $data['absensi'] = $absensi;
        $pdf = Pdf::loadView('pdf.latsar.absensi.v1', $data)->setPaper('a4', 'landscape');
        // return view('pdf.latsar.absensi.v1', $data);
        $name = "{$title}.pdf";
        $result = $pdf->download($name);

        delete_file($path);
        return $result;
    }

    public function barcode_dwonload(Kegiatan $absensi): mixed
    {
        $folder_path = Kegiatan::image_folder;
        $name = "{$absensi->slug}.png";
        $file = public_path("$folder_path/$name");
        $url = route('peserta.absensi.checkin', $absensi->key);
        qrc_generate($url, 1000, save: true, save_path: $file);
        $headers = ['Content-type: image/png'];
        return response()->download($file, $name, $headers);
    }
}
