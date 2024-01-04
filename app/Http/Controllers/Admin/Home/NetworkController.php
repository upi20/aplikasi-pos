<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NetworkController extends Controller
{
    private $key = 'setting.home.network';
    private $image_folder = '/upload/home/network';

    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $image_folder = $this->image_folder;

        $view = path_view('pages.admin.home.network');
        $data = compact('page_attr', 'view', 'image_folder', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update(Request $request)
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
        setting_set("$this->key.sub_title", $request->sub_title);
        setting_set("$this->key.invite", $request->invite);
        setting_set("$this->key.paragraf1", $request->paragraf1);
        setting_set("$this->key.sub_paragraf1", $request->sub_paragraf1);
        setting_set("$this->key.paragraf2", $request->paragraf2);
        setting_set("$this->key.sub_paragraf2", $request->sub_paragraf2);
        return response()->json();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
            'sub_title' => setting_get("$this->key.sub_title"),
            'invite' => setting_get("$this->key.invite"),
            'paragraf1' => setting_get("$this->key.paragraf1"),
            'sub_paragraf1' => setting_get("$this->key.sub_paragraf1"),
            'paragraf2' => setting_get("$this->key.paragraf2"),
            'sub_paragraf2' => setting_get("$this->key.sub_paragraf2"),
            'foto' => setting_get("$this->key.foto"),
            'foto_link' => url($this->image_folder . '/' . setting_get("$this->key.foto")),
        ];
    }
}
