<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use App\Models\Home\Service;
use App\Models\Home\ServiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class ServiceController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'tampilkan' => ['required', 'string'],
        'deskripsi' => ['required', 'string'],
    ];

    private $key = Service::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return Service::datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.home.service');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Service();
            $urutan = $request->urutan ?? ((Service::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->deskripsi = $request->deskripsi;
            $model->save();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Service::feClearCache();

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
            $model = Service::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            DB::beginTransaction();
            $urutan = $request->urutan ?? ((Service::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->deskripsi = $request->deskripsi;
            $model->save();

            // delete current item
            $model->items()->delete();

            // insert new items
            foreach ($request->items ?? [] as $urutan => $nama) $this->insertItem($model->id, $urutan, $nama);

            Service::feClearCache();
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Service $model): mixed
    {
        try {
            $model->delete();
            Service::feClearCache();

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
                $return = $this->delete(Service::find($id));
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
        $model = Service::findOrFail($request->id);
        $model->items;
        return $model;
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null, true);
        setting_set("$this->key.title", $request->title, true);
        setting_set("$this->key.sub_title", $request->sub_title, true);
        setting_set("$this->key.footer", $request->footer, true);
        return response()->json([]);
    }

    public function perbaiki_urutan(Request $request)
    {
        return Service::perbaiki_urutan();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible", db: true),
            'title' => setting_get("$this->key.title", db: true),
            'sub_title' => setting_get("$this->key.sub_title", db: true),
            'footer' => setting_get("$this->key.footer", db: true),
        ];
    }

    public function insertItem($parent_id, $urutan, $nama)
    {
        $model = new ServiceItem();
        $model->urutan = $urutan;
        $model->service_id = $parent_id;
        $model->nama = $nama;
        $model->save();
    }
}
