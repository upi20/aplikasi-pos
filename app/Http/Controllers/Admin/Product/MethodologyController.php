<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\Methodology;
use App\Models\Product\MethodologyItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class MethodologyController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'tampilkan' => ['required', 'string'],
    ];

    private $key = Methodology::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return Methodology::datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.product.methodology');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Methodology();
            $urutan = $request->urutan ?? ((Methodology::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Methodology::feClearCache();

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
            $model = Methodology::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            DB::beginTransaction();
            $urutan = $request->urutan ?? ((Methodology::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            // delete current item
            $model->items()->delete();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Methodology::feClearCache();
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Methodology $model): mixed
    {
        try {
            $model->delete();
            Methodology::feClearCache();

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
                $return = $this->delete(Methodology::find($id));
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
        $model = Methodology::findOrFail($request->id);
        $model->items;
        return $model;
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        return response()->json([]);
    }

    public function perbaiki_urutan(Request $request)
    {
        return Methodology::perbaiki_urutan();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
        ];
    }

    public function insertItem($parent_id, $urutan, $nama)
    {
        $model = new MethodologyItem();
        $model->urutan = $urutan;
        $model->methodology_id = $parent_id;
        $model->nama = $nama;
        $model->save();
    }
}
