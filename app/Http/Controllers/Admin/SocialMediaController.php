<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use App\Models\SocialMedia;

class SocialMediaController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'int'],
        'nama' => ['required', 'string', 'max:255'],
        'link' => ['nullable', 'string', 'max:255'],
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        'icon' => ['nullable', 'string', 'max:255'],
        'tampilkan' => ['required', 'string', 'max:255'],
    ];

    private $image_folder = SocialMedia::image_folder;
    private $key = SocialMedia::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return  SocialMedia::datatable($request);

        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.social_media');
        $data = compact('page_attr', 'view', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request)
    {
        try {
            $request->validate($this->validate_model);

            $model = new SocialMedia();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
            }
            $model->foto = $foto;

            $urutan = $request->urutan ?? ((SocialMedia::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->icon = $request->icon;
            $model->link = $request->link;
            $model->save();

            SocialMedia::feClearCache();

            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $model = SocialMedia::findOrFail($request->id);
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

            $urutan = $request->urutan ?? ((SocialMedia::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->icon = $request->icon;
            $model->link = $request->link;
            $model->save();

            SocialMedia::feClearCache();

            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(SocialMedia $model)
    {
        try {
            $model->delete();
            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }
            SocialMedia::feClearCache();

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
                $return = $this->delete(SocialMedia::find($id));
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
        $get = SocialMedia::findOrFail($request->id);
        $get->foto_link = $get->fotoUrl();
        return $get;
    }

    public function perbaiki_urutan(Request $request)
    {
        return SocialMedia::perbaiki_urutan();
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        return response()->json([]);
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
        ];
    }
}
