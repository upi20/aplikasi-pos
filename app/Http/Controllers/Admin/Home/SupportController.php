<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use App\Models\Home\Support;
use App\Models\Home\SupportItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class SupportController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'tampilkan' => ['required', 'string'],
    ];

    private $key = Support::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return Support::datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.home.support');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Support();
            $urutan = $request->urutan ?? ((Support::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            // items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Support::feClearCache();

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
            $model = Support::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((Support::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            // delete current item
            $model->items()->delete();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Support::feClearCache();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Support $model): mixed
    {
        try {
            $model->delete();
            Support::feClearCache();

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
                $return = $this->delete(Support::find($id));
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
        $model = Support::findOrFail($request->id);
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
        return Support::perbaiki_urutan();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
            'sub_title' => setting_get("$this->key.sub_title"),
        ];
    }

    public function insertItem($parent_id, $urutan, $nama)
    {
        $model = new SupportItem();
        $model->urutan = $urutan;
        $model->support_id = $parent_id;
        $model->nama = $nama;
        $model->save();
    }
}
