<?php

namespace App\Http\Controllers\Admin\Latsar\Kuis;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Kuis\Kegiatan;
use App\Models\Latsar\Kuis\Soal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class SoalController extends Controller
{
    private $validate_model = [
        'kegiatan_id' => ['required', 'integer'],
        'nomor' => ['nullable', 'integer'],
        'soal' => ['required', 'string'],
        'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp'],
        'pilihan_a' => ['nullable', 'string'],
        'pilihan_b' => ['nullable', 'string'],
        'pilihan_c' => ['nullable', 'string'],
        'pilihan_d' => ['nullable', 'string'],
        'pilihan_e' => ['nullable', 'string'],
        'jawaban' => ['required', 'string'],
        'durasi' => ['required', 'integer', 'max:60', 'min:10'],
    ];

    public function index(Request $request, Kegiatan $kegiatan)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'kegiatan', min: 2), isChild: true, title: 'Daftar Pertanyaan');
        $page_attr['navigation'] = h_prefix(param: 'kegiatan', min: 2);
        $view = path_view('pages.admin.latsar.kuis.soal');
        $data = compact('page_attr', 'view', 'kegiatan');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return Soal::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {

            DB::beginTransaction();
            $kegiatan = Kegiatan::find($request->kegiatan_id);
            if ($kegiatan->dibuka == 1) {
                return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
            }
            $request->validate($this->validate_model);

            $model = new Soal();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Soal::image_folder), $foto);
            }
            $model->kegiatan_id = $request->kegiatan_id;
            if (is_null($request->nomor)) {
                $max = Soal::where('kegiatan_id', $request->kegiatan_id)->max('nomor');
                $model->nomor = is_null($max) ? 1 : $max + 1;
            } else {
                $model->nomor = $request->nomor;
            }
            $model->soal = $request->soal;
            $model->pilihan_a = $request->pilihan_a;
            $model->pilihan_b = $request->pilihan_b;
            $model->pilihan_c = $request->pilihan_c;
            $model->pilihan_d = $request->pilihan_d;
            $model->pilihan_e = $request->pilihan_e;
            $model->jawaban = $request->jawaban;
            $model->durasi = $request->durasi;
            $model->save();

            $kegiatan->jml_soal = $kegiatan->soals->count();
            $kegiatan->save();
            DB::beginTransaction();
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
            $kegiatan = Kegiatan::find($request->kegiatan_id);
            if ($kegiatan->dibuka == 1) {
                return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
            }

            $model = Soal::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));
            // foto handle
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Soal::image_folder), $foto);

                // delete foto
                if ($model->foto) {
                    $path = public_path(Soal::image_folder . "/$model->foto");
                    delete_file($path);
                }
                // save foto
                $model->foto = $foto;
            }
            $model->kegiatan_id = $request->kegiatan_id;
            $model->nomor = $request->nomor;
            $model->soal = $request->soal;
            $model->pilihan_a = $request->pilihan_a;
            $model->pilihan_b = $request->pilihan_b;
            $model->pilihan_c = $request->pilihan_c;
            $model->pilihan_d = $request->pilihan_d;
            $model->pilihan_e = $request->pilihan_e;
            $model->jawaban = $request->jawaban;
            $model->durasi = $request->durasi;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Soal $model): mixed
    {
        try {
            DB::beginTransaction();
            $kegiatan = Kegiatan::find($model->kegiatan_id);
            if ($kegiatan->dibuka == 1) {
                return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
            }

            $model->delete();
            // delete foto
            if ($model->foto) {
                $path = public_path(Soal::image_folder . "/$model->foto");
                delete_file($path);
            }

            $kegiatan->jml_soal = $kegiatan->soals->count();
            $kegiatan->save();
            DB::commit();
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
            foreach ($request->ids as $id) {
                $return = $this->delete(Soal::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
            }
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
        return Soal::findOrFail($request->id);
    }

    public function format(Request $request)
    {
        return Soal::format($request);
    }

    public function import(Request $request)
    {
        DB::beginTransaction();
        $kegiatan = Kegiatan::find($request->kegiatan_id);
        if ($kegiatan->dibuka == 1) {
            return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
        }

        Soal::import($request, $kegiatan);

        $kegiatan->jml_soal = $kegiatan->soals->count();
        $kegiatan->save();
        DB::commit();
        return true;
    }

    public function perbaiki_nomor(Request $request)
    {
        $kegiatan = Kegiatan::find($request->kegiatan_id);
        if ($kegiatan->dibuka == 1) {
            return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
        }
        return Soal::perbaiki_nomor($kegiatan);
    }
}
