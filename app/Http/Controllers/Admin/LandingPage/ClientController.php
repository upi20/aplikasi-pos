<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use App\Models\LandingPage\Client;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ClientController extends Controller
{
    private $validate_model = [
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        'urutan' => ['nullable', 'integer'],
        'title' => ['required', 'string'],
    ];

    private $image_folder = Client::image_folder;
    private $key = Client::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return $this->datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.landing_page.client');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Client();
            $urutan = $request->urutan ?? ((Client::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->save();

            // simpan foto
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = $model->slug . date('YmdHis') . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
            }

            $model->foto = $foto;
            $model->save();

            Client::feClearCache();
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
            $model = Client::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((Client::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->save();

            // foto handle
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = $model->slug . date('YmdHis') . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($model->foto) {
                    $path = public_path("$this->image_folder/$model->foto");
                    delete_file($path);
                }

                // save foto
                $model->foto = $foto;
                $model->save();
            }

            Client::feClearCache();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Client $model): mixed
    {
        try {
            $model->delete();

            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }

            Client::feClearCache();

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
                $return = $this->delete(Client::find($id));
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
        $get = Client::findOrFail($request->id);
        $get->foto_link = $get->fotoUrl();
        return $get;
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
        return Client::perbaiki_urutan();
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
        $model = Client::query();
        return DataTables::eloquent($model)
            ->addColumn('foto_link', function (Client $client) {
                return $client->fotoUrl();
            })
            ->toJson();
    }
}
