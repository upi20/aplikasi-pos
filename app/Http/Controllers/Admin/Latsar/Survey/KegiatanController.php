<?php

namespace App\Http\Controllers\Admin\Latsar\Survey;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Survey\Kegiatan;
use App\Models\Latsar\Survey\Pertanyaan;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class KegiatanController extends Controller
{
    private $validate_model = [
        'latsar_id' => ['required', 'integer'],
        'angkatan' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'tanggal' => ['required', 'date'],
        'status' => ['required', 'integer'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Kegiatan::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = Kegiatan::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.survey.kegiatan');
        $data = compact('page_attr', 'view', 'latsars', 'angkatans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Kegiatan();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Kegiatan::image_folder), $foto);
            }

            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->status = $request->status;
            // save foto
            $model->foto = $foto;
            $model->save();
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

            // foto handle
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Kegiatan::image_folder), $foto);

                // delete foto
                if ($model->foto) {
                    $path = public_path(Kegiatan::image_folder . "/$model->foto");
                    delete_file($path);
                }
                // save foto
                $model->foto = $foto;
            }

            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->status = $request->status;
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

            // delete foto
            if ($model->foto) {
                $path = public_path(Kegiatan::image_folder . "/$model->foto");
                delete_file($path);
            }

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
        $model = Kegiatan::findOrFail($request->id);
        $model->foto_link = $model->fotoUrl();
        return $model;
    }
}
