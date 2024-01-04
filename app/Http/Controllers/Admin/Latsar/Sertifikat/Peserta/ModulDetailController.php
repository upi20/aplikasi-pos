<?php

namespace App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Kuis\Kegiatan;
use App\Models\Latsar\Sertifikat\Modul;
use App\Models\Latsar\Sertifikat\ModulDetail;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class ModulDetailController extends Controller
{
    private $validate_model = [
        'modul_id' => ['required', 'integer'],
        'no' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
    ];

    public function index(Request $request, Modul $modul)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'sertifikat', min: 3), isChild: true, title: 'Daftar Modul Poin');
        $page_attr['navigation'] = h_prefix(param: 'sertifikat', min: 3);
        $view = path_view('pages.admin.latsar.sertifikat.modul_detail');
        $data = compact('page_attr', 'view', 'modul');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return ModulDetail::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new ModulDetail();
            $model->modul_id = $request->modul_id;
            if (is_null($request->no)) {
                $max = ModulDetail::where('modul_id', $request->modul_id)->max('no');
                $model->no = is_null($max) ? 1 : $max + 1;
            } else {
                $model->no = $request->no;
            }
            $model->nama = $request->nama;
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
            $model = ModulDetail::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $model->modul_id = $request->modul_id;
            $model->no = $request->no;
            $model->nama = $request->nama;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(ModulDetail $model): mixed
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
            foreach ($request->ids as $id) {
                $return = $this->delete(ModulDetail::find($id));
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
        return ModulDetail::findOrFail($request->id);
    }

    public function perbaiki_no(Request $request)
    {
        $detail = Modul::find($request->modul_id);
        return ModulDetail::perbaiki_no($detail);
    }
}
