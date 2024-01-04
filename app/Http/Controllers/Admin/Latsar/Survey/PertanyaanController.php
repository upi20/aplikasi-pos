<?php

namespace App\Http\Controllers\Admin\Latsar\Survey;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Survey\Kegiatan;
use App\Models\Latsar\Survey\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class PertanyaanController extends Controller
{
    private $validate_model = [
        'kegiatan_id' => ['required', 'integer'],
        'nomor' => ['nullable', 'integer'],
        'pertanyaan' => ['required', 'string'],
        'type' => ['required', 'integer'],
    ];

    public function index(Request $request, Kegiatan $kegiatan)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'kegiatan', min: 2), isChild: true, title: 'Daftar Pertanyaan');
        $page_attr['navigation'] = h_prefix(param: 'kegiatan', min: 2);
        $view = path_view('pages.admin.latsar.survey.pertanyaan');
        $data = compact('page_attr', 'view', 'kegiatan');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return Pertanyaan::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $kegiatan = Kegiatan::find($request->kegiatan_id);
            if ($kegiatan->status > 0) return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sudah diumumkan'], 400);
            $request->validate($this->validate_model);
            $model = new Pertanyaan();
            $model->kegiatan_id = $request->kegiatan_id;
            if (is_null($request->nomor)) {
                $max = Pertanyaan::where('kegiatan_id', $request->kegiatan_id)->max('nomor');
                $model->nomor = is_null($max) ? 1 : $max + 1;
            } else {
                $model->nomor = $request->nomor;
            }
            $model->pertanyaan = $request->pertanyaan;
            $model->type = $request->type;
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
            $model = Pertanyaan::findOrFail($request->id);
            $request->validate(array_merge(['id' => ['required', 'int',]], $this->validate_model));
            $model->kegiatan_id = $request->kegiatan_id;
            $model->nomor = $request->nomor;
            $model->pertanyaan = $request->pertanyaan;
            $model->type = $request->type;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Pertanyaan $model): mixed
    {
        try {
            $kegiatan = Kegiatan::find($model->kegiatan_id);
            if ($kegiatan->status > 0) return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sudah diumumkan'], 400);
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
            foreach ($request->ids as $id) {
                $return = $this->delete(Pertanyaan::find($id));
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
        return Pertanyaan::findOrFail($request->id);
    }

    public function format(Request $request)
    {
        return Pertanyaan::format($request);
    }

    public function import(Request $request)
    {
        DB::beginTransaction();
        $kegiatan = Kegiatan::find($request->kegiatan_id);
        if ($kegiatan->status > 0) return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sudah diumumkan'], 400);

        Pertanyaan::import($request, $kegiatan);
        $kegiatan->jml_pertanyaan = $kegiatan->pertanyaans->count();
        $kegiatan->save();
        DB::commit();
        return true;
    }

    public function perbaiki_nomor(Request $request)
    {
        $kegiatan = Kegiatan::find($request->kegiatan_id);
        return Pertanyaan::perbaiki_nomor($kegiatan);
    }
}
