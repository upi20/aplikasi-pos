<?php

namespace App\Http\Controllers\Admin\Team;

use App\Http\Controllers\Controller;
use App\Models\Team\Kategori;
use App\Models\Team\Team;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class TeamController extends Controller
{
    private $validate_model = [
        'kategori_id' => ['nullable', 'integer'],
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg'],
        'jabatan' => ['required', 'string'],
    ];

    private $image_folder = Team::image_folder;

    public function index(Request $request, Kategori $kategori)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 2));
        $view = path_view('pages.admin.team.list');
        $isTimAkselerasi = false;
        $data = compact('page_attr', 'view', 'kategori', 'isTimAkselerasi');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function akselerasi(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 2));
        $view = path_view('pages.admin.team.list');
        $isTimAkselerasi = true;
        $data = compact('page_attr', 'view', 'isTimAkselerasi');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return Team::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Team();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
            }

            $model->foto = $foto;

            if (is_null($request->urutan)) {
                $max = Team::whereKategoriId($request->kategori_id)->max('urutan');
                $model->urutan = is_null($max) ? 1 : $max + 1;
            } else $model->urutan = $request->urutan;

            $model->nama = $request->nama;
            $model->jabatan = $request->jabatan;
            $model->kategori_id = $request->kategori_id;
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
            $model = Team::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            // foto handle
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($model->foto) {
                    $path = public_path("$this->image_folder/$model->foto");
                    delete_file($path);
                }
                // save foto
                $model->foto = $foto;
            }

            if (is_null($request->urutan)) {
                $max = Team::whereKategoriId($request->kategori_id)->max('urutan');
                $model->urutan = is_null($max) ? 1 : $max + 1;
            } else $model->urutan = $request->urutan;

            $model->nama = $request->nama;
            $model->jabatan = $request->jabatan;
            $model->kategori_id = $request->kategori_id;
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

    public function delete(Team $model): mixed
    {
        try {
            $model->delete();
            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }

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
        return Team::findOrFail($request->id);
    }

    public function perbaiki_urutan(Request $request)
    {
        $kategori = Kategori::findOrFail($request->kategori_id);
        return Team::perbaiki_urutan($kategori);
    }
}
