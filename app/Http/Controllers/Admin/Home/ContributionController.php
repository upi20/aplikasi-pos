<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use App\Models\Home\Contribution;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class ContributionController extends Controller
{
    private $validate_model = [
        'name' => ['required', 'string'],
        'company' => ['required', 'string'],
        'industry' => ['required', 'string'],
        'website_company' => ['required', 'string'],
        'email' => ['required', 'string'],
        'whatsapp' => ['required', 'string'],
        'position' => ['required', 'string'],
        // 'type' => ['required', 'string'],
    ];

    private $image_folder = '/upload/home/contribution';
    private $key = Contribution::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return Contribution::datatable($request);
        $types = Contribution::distinct()->orderBy('type', 'desc')->pluck('type');
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.home.contribution');
        $data = compact('page_attr', 'setting', 'view', 'types');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Contribution();
            $model->name = $request->name;
            $model->company = $request->company;
            $model->industry = $request->industry;
            $model->website_company = $request->website_company;
            $model->email = $request->email;
            $model->whatsapp = $request->whatsapp;
            $model->position = $request->position;
            $model->type = $request->type;
            $model->save();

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
            $model = Contribution::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $model->name = $request->name;
            $model->company = $request->company;
            $model->industry = $request->industry;
            $model->website_company = $request->website_company;
            $model->email = $request->email;
            $model->whatsapp = $request->whatsapp;
            $model->position = $request->position;
            $model->type = $request->type;
            $model->save();


            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Contribution $model): mixed
    {
        try {
            $model->delete();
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
                $return = $this->delete(Contribution::find($id));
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
        return Contribution::findOrFail($request->id);
    }

    public function setting(Request $request)
    {
        $old_foto = setting_get("$this->key.foto");
        if ($image = $request->file('foto')) {
            $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($this->image_folder), $foto);

            // delete foto
            if ($old_foto) {
                $path = public_path("$this->image_folder/$old_foto");
                delete_file($path);
            }
            $old_foto = $foto;
            setting_set("$this->key.foto", $foto);
        }
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        return response()->json([]);
    }

    public function getSetting()
    {
        return (object)[
            'foto' => setting_get("$this->key.foto"),
            'foto_link' => url($this->image_folder . '/' . setting_get("$this->key.foto")),
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
        ];
    }
}
