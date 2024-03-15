<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    private $key = 'setting.landing_page.hero';
    private $image_folder = '/upload/landing_page/hero';
    public $fotoSizes = [
        'bg' => 'Background',
        'bk_top' => 'Kurung Atas',
        'bk_bottom' => 'Kurung Bawah',
        'check' => 'Ceklis',
    ];

    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();

        $view = path_view('pages.admin.landing_page.hero');
        $fotoSizes = $this->fotoSizes;
        $data = compact('page_attr', 'view',  'setting', 'fotoSizes');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update(Request $request)
    {
        foreach ($this->fotoSizes as $size => $desc) {
            $old_foto = setting_get("$this->key.foto_$size");
            if ($image = $request->file("foto_$size")) {
                $foto = date('YmdHis') . $size . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($old_foto) {
                    $path = public_path("$this->image_folder/$old_foto");
                    delete_file($path);
                }
                $old_foto = $foto;
                setting_set("$this->key.foto_$size", $foto);
            }
        }

        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        setting_set("$this->key.sub_title_vertical", $request->sub_title_vertical);
        setting_set("$this->key.sub_title_horizontal", $request->sub_title_horizontal);
        setting_set("$this->key.btn_link", $request->btn_link);
        setting_set("$this->key.btn_title", $request->btn_title);
        return response()->json();
    }

    public function getSetting()
    {
        $setting = [
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
            'sub_title_vertical' => setting_get("$this->key.sub_title_vertical"),
            'sub_title_horizontal' => setting_get("$this->key.sub_title_horizontal"),
            'btn_link' => setting_get("$this->key.btn_link"),
            'btn_title' => setting_get("$this->key.btn_title"),
        ];

        foreach ($this->fotoSizes as $size => $desc) {
            $setting["foto_$size"] = setting_get("$this->key.foto_$size");
            $setting["foto_link_$size"] = url($this->image_folder . '/' . setting_get("$this->key.foto_$size"));
        }

        return (object) $setting;
    }
}
