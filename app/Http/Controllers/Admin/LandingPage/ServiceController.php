<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use App\Models\LandingPage\Service;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'title' => ['required', 'string'],
        'description' => ['required', 'string'],
    ];

    private $key = Service::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return $this->datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.landing_page.service');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Service();
            $urutan = $request->urutan ?? ((Service::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->description = $request->description;
            $model->save();
            Service::feClearCache();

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

            $urutan = $request->urutan ?? ((Service::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->description = $request->description;
            $model->save();
            Service::feClearCache();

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
        return Service::findOrFail($request->id);
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null, true);
        setting_set("$this->key.title", $request->title, true);
        setting_set("$this->key.sub_title", $request->sub_title, true);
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
        ];
    }

    private function datatable(Request $request)
    {
        $model = Service::query();
        return DataTables::eloquent($model)->toJson();
    }
}
