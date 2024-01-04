<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    private $key = 'setting.product.hero';
    private $image_folder = '/upload/home/hero';

    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();

        $view = path_view('pages.admin.product.hero');
        $data = compact('page_attr', 'view', 'setting');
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
        setting_set("$this->key.deskripsi", $request->deskripsi);
        return response()->json();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
            'sub_title' => setting_get("$this->key.sub_title"),
            'deskripsi' => setting_get("$this->key.deskripsi"),
            'foto' => setting_get("$this->key.foto"),
            'foto_link' => url($this->image_folder . '/' . setting_get("$this->key.foto")),
        ];
    }
}
