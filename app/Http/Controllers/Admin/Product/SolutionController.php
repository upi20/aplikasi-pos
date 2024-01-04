<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\Solution;
use App\Models\Product\SolutionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class SolutionController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'deskripsi' => ['required', 'string'],
        'tampilkan' => ['required', 'string'],
    ];

    private $key = Solution::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return Solution::datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.product.solution');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Solution();
            $urutan = $request->urutan ?? ((Solution::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->deskripsi = $request->deskripsi;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Solution::feClearCache();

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
            $model = Solution::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            DB::beginTransaction();
            $urutan = $request->urutan ?? ((Solution::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->deskripsi = $request->deskripsi;
            $model->tampilkan = $request->tampilkan;
            $model->save();
            // delete current item
            $model->items()->delete();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Solution::feClearCache();
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Solution $model): mixed
    {
        try {
            $model->delete();
            Solution::feClearCache();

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
                $return = $this->delete(Solution::find($id));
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
        $model = Solution::findOrFail($request->id);
        $model->items;
        return $model;
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        setting_set("$this->key.sub_title", $request->sub_title);
        return response()->json([]);
    }

    public function perbaiki_urutan(Request $request)
    {
        return Solution::perbaiki_urutan();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
            'sub_title' => setting_get("$this->key.sub_title"),
        ];
    }

    public function insertItem($solution_id, $urutan, $nama)
    {
        $model = new SolutionItem();
        $model->urutan = $urutan;
        $model->solution_id = $solution_id;
        $model->nama = $nama;
        $model->save();
    }
}
