<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use App\Models\LandingPage\Client;
use App\Models\LandingPage\ClientGalery;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ClientGaleryController extends Controller
{
    private $validate_model = [
        'client_id' => ['required', 'integer'],
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        'urutan' => ['nullable', 'integer'],
        'title' => ['required', 'string'],
    ];

    private $image_folder = ClientGalery::image_folder;

    public function index(Request $request, Client $client)
    {
        if (is_null($client->title)) return redirect(route(h_prefix(min: 1)));

        $page_attr = adminBreadcumb(h_prefix(min: 2), isChild: true, title: 'Client Galery');
        $page_attr['navigation'] = h_prefix(min: 2);

        $view = path_view('pages.admin.landing_page.client_galery');
        $data = compact('page_attr', 'view', 'client');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new ClientGalery();
            $urutan = $request->urutan ?? ((ClientGalery::whereClientId($request->client_id)->max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->client_id = $request->client_id;
            $model->date = $request->date;
            $model->save();

            // simpan foto
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = $model->slug . date('YmdHis') . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
            }

            $model->foto = $foto;
            $model->save();

            ClientGalery::feClearCache();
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
            $model = ClientGalery::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((ClientGalery::whereClientId($request->client_id)->max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->title = $request->title;
            $model->client_id = $request->client_id;
            $model->date = $request->date;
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

            ClientGalery::feClearCache();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(ClientGalery $model): mixed
    {
        try {
            $model->delete();

            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }

            ClientGalery::feClearCache();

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
                $return = $this->delete(ClientGalery::find($id));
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
        $get = ClientGalery::findOrFail($request->id);
        $get->foto_link = $get->fotoUrl();
        return $get;
    }

    public function perbaiki_urutan(Request $request)
    {
        return ClientGalery::perbaiki_urutan($request->client_id);
    }

    public function datatable(Request $request)
    {
        $model = ClientGalery::query();
        if (isset($request->filter['client_id'])) $model->whereClientId($request->filter['client_id']);
        return DataTables::eloquent($model)
            ->addColumn('foto_link', function (ClientGalery $client) {
                return $client->fotoUrl();
            })
            ->toJson();
    }
}
