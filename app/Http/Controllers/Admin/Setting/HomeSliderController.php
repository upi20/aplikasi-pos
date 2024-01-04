<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Models\Setting\HomeSlider;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class HomeSliderController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string', 'max:255'],
        'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp'],
        'title' => ['nullable', 'string'],
        'title_props' => ['nullable', 'string'],
        'sub_title' => ['nullable', 'string'],
        'sub_title_props' => ['nullable', 'string'],
        'button' => ['nullable', 'string'],
        'button_props' => ['nullable', 'string'],
        'tampilkan' => ['required', 'string'],
    ];

    private $image_folder = HomeSlider::image_folder;

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return HomeSlider::datatable($request);
        }
        $image_folder = $this->image_folder;
        $page_attr = adminBreadcumb(h_prefix());

        $view = path_view('pages.admin.setting.home_slider');
        $data = compact('page_attr', 'image_folder', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new HomeSlider();
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
                $model->foto = $foto;
            }

            $model->urutan = $request->urutan ?? ((HomeSlider::max('urutan') ?? 0) + 1);
            $model->nama = $request->nama;
            $model->title = $request->title;
            $model->title_props = $request->title_props;
            $model->sub_title = $request->sub_title;
            $model->sub_title_props = $request->sub_title_props;
            $model->button = $request->button;
            $model->button_props = $request->button_props;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            HomeSlider::feClearCache();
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
            $model = HomeSlider::findOrFail($request->id);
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

            $model->urutan = $request->urutan ?? ((HomeSlider::max('urutan') ?? 0) + 1);

            $model->nama = $request->nama;
            $model->title = $request->title;
            $model->title_props = $request->title_props;
            $model->sub_title = $request->sub_title;
            $model->sub_title_props = $request->sub_title_props;
            $model->button = $request->button;
            $model->button_props = $request->button_props;
            $model->tampilkan = $request->tampilkan;
            $model->save();

            HomeSlider::feClearCache();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(HomeSlider $model): mixed
    {
        try {
            $model->delete();
            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }

            HomeSlider::feClearCache();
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
                $return = $this->delete(HomeSlider::find($id));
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
        $model = HomeSlider::findOrFail($request->id);
        $model->foto_url = $model->fotoUrl();
        return $model;
    }


    public function perbaiki_urutan(Request $request)
    {
        return HomeSlider::perbaiki_urutan();
    }
}
