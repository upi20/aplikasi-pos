<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Models\Team\Team;
use App\Models\Team\Kategori;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class KateogriController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string'],
        'urutan' => ['nullable', 'integer'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Kategori::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());

        $view = path_view('pages.admin.team.kategori');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Kategori();
            $model->nama = $request->nama;
            if (is_null($request->urutan)) {
                $max = Kategori::max('urutan');
                $model->urutan = is_null($max) ? 1 : $max + 1;
            } else $model->urutan = $request->urutan;
            $model->save();

            Team::clearCache();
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
            $model = Kategori::findOrFail($request->id);
            if (is_null($request->urutan)) {
                $max = Kategori::max('urutan');
                $model->urutan = is_null($max) ? 1 : $max + 1;
            } else $model->urutan = $request->urutan;
            $model->nama = $request->nama;
            $model->save();

            Team::clearCache();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Kategori $model): mixed
    {
        try {
            $model->delete();

            Team::clearCache();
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
        return Kategori::findOrFail($request->id);
    }

    public function perbaiki_urutan(Request $request)
    {
        return Kategori::perbaiki_urutan();
    }
}
