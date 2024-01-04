<?php

namespace App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Sertifikat\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;
use Illuminate\Support\Str;

class SertifikatController extends Controller
{
    private $validate_model = [
        'latsar_id' => ['required', 'integer'],
        'angkatan' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'tanggal' => ['required', 'date'],
        'ttd' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
        'bg_depan' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
        'bg_belakang' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
        'no_sertifikat' => ['required', 'string'],
        'diberikan' => ['required', 'string'],
        'keterangan' => ['required', 'string'],
        'instansi' => ['required', 'string'],
        'pejabat' => ['required', 'string'],
        'jabatan' => ['required', 'string'],
        'nip' => ['required', 'string'],
        'tempat' => ['required', 'string'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Sertifikat::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = Sertifikat::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.sertifikat.sertifikat');
        $data = compact('page_attr', 'view', 'latsars', 'angkatans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Sertifikat();
            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->no_sertifikat = $request->no_sertifikat;
            $model->diberikan = $request->diberikan;
            $model->keterangan = $request->keterangan;
            $model->instansi = $request->instansi;
            $model->pejabat = $request->pejabat;
            $model->jabatan = $request->jabatan;
            $model->nip = $request->nip;
            $model->tempat = $request->tempat;
            $model->status = 0;
            $model->save();

            // foto
            $image_folder = Sertifikat::image_folder;
            foreach (['ttd', 'bg_depan', 'bg_belakang'] as $key) {
                if ($file = $request->file($key)) {
                    $name = date('YmdHis') . $model->slug . Str::random(3) . "." . $file->getClientOriginalExtension();
                    $file->move(public_path($image_folder), $name);
                    $model->{$key} = $name;
                }
            }
            $model->save();

            // create sertifikat peserta
            Sertifikat::buatSertifikatPeserta($model);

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
            DB::beginTransaction();
            $model = Sertifikat::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));
            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->no_sertifikat = $request->no_sertifikat;
            $model->diberikan = $request->diberikan;
            $model->keterangan = $request->keterangan;
            $model->instansi = $request->instansi;
            $model->pejabat = $request->pejabat;
            $model->jabatan = $request->jabatan;
            $model->nip = $request->nip;
            $model->tempat = $request->tempat;
            $model->save();

            // update foto
            $image_folder = Sertifikat::image_folder;
            foreach (['ttd', 'bg_depan', 'bg_belakang'] as $key) {
                if ($file = $request->file($key)) {
                    // save file
                    $name = date('YmdHis') . $model->slug . Str::random(3) . "." . $file->getClientOriginalExtension();
                    $file->move(public_path($image_folder), $name);

                    // delete file
                    if ($model->foto) {
                        $path = public_path("$image_folder/" . $model->{$key});
                        delete_file($path);
                    }

                    // save db
                    $model->{$key} = $name;
                }
            }
            $model->save();

            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Sertifikat $model): mixed
    {
        try {

            DB::beginTransaction();
            $image_folder = Sertifikat::image_folder;
            foreach (['ttd', 'bg_depan', 'bg_belakang'] as $key) {
                if ($model->foto) {
                    $path = public_path("$image_folder/" . $model->{$key});
                    delete_file($path);
                }
            }

            $model->delete();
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
                $return = $this->delete(Sertifikat::find($id));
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
        return Sertifikat::findOrFail($request->id);
    }

    public function set_status(Request $request): mixed
    {
        try {
            DB::beginTransaction();
            $model = Sertifikat::findOrFail($request->id);
            $model->status = $request->status;
            $model->save();

            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }
}
