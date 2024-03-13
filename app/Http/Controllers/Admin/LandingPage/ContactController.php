<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    private $key = 'setting.landing_page.contact';
    private $image_folder = '/upload/landing_page/contact';

    public function index()
    {
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();

        $view = path_view('pages.admin.landing_page.contact');
        $data = compact('page_attr', 'view',  'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update_cta(Request $request)
    {
        setting_set("$this->key.cta_visible", $request->cta_visible != null);
        setting_set("$this->key.cta_title", $request->cta_title);
        setting_set("$this->key.cta_btn", $request->cta_btn);
        setting_set("$this->key.cta_btn_link", $request->cta_btn_link);
        return response()->json();
    }

    public function update_footer(Request $request)
    {
        $old_foto = setting_get("$this->key.footer_title_image");
        if ($image = $request->file("footer_title_image")) {
            $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($this->image_folder), $foto);

            // delete foto
            if ($old_foto) {
                $path = public_path("$this->image_folder/$old_foto");
                delete_file($path);
            }
            $old_foto = $foto;
            setting_set("$this->key.footer_title_image", $foto);
        }

        // ========================================================================================
        // footer =================================================================================
        setting_set("$this->key.footer_visible", $request->footer_visible != null);
        setting_set("$this->key.footer_title", $request->footer_title);

        // footer sosmed
        setting_set("$this->key.footer_sosmed_x", $request->footer_sosmed_x);
        setting_set("$this->key.footer_sosmed_facebook", $request->footer_sosmed_facebook);
        setting_set("$this->key.footer_sosmed_tiktok", $request->footer_sosmed_tiktok);
        setting_set("$this->key.footer_sosmed_instagram", $request->footer_sosmed_instagram);
        setting_set("$this->key.footer_sosmed_wa", $request->footer_sosmed_wa);

        // footer address
        setting_set("$this->key.footer_address", $request->footer_address);
        setting_set("$this->key.footer_address_title", $request->footer_address_title);

        // footer contact
        setting_set("$this->key.footer_contact_title", $request->footer_contact_title);

        // footer contact email
        setting_set("$this->key.footer_contact_email_1", $request->footer_contact_email_1);
        setting_set("$this->key.footer_contact_email_2", $request->footer_contact_email_2);
        setting_set("$this->key.footer_contact_email_3", $request->footer_contact_email_3);
        setting_set("$this->key.footer_contact_email_4", $request->footer_contact_email_4);

        // footer contact whatsapp
        setting_set("$this->key.footer_contact_whatsapp_1_name", $request->footer_contact_whatsapp_1_name);
        setting_set("$this->key.footer_contact_whatsapp_1_no", $request->footer_contact_whatsapp_1_no);
        setting_set("$this->key.footer_contact_whatsapp_2_name", $request->footer_contact_whatsapp_2_name);
        setting_set("$this->key.footer_contact_whatsapp_2_no", $request->footer_contact_whatsapp_2_no);

        // footer no telp
        setting_set("$this->key.footer_contact_telp_1_name", $request->footer_contact_telp_1_name);
        setting_set("$this->key.footer_contact_telp_1_no", $request->footer_contact_telp_1_no);
        setting_set("$this->key.footer_contact_telp_2_name", $request->footer_contact_telp_2_name);
        setting_set("$this->key.footer_contact_telp_2_no", $request->footer_contact_telp_2_no);
        return response()->json();
    }

    public function getSetting()
    {
        $setting = [
            // cta
            'cta_visible' => setting_get("$this->key.cta_visible"),
            'cta_title' => setting_get("$this->key.cta_title"),
            'cta_btn' => setting_get("$this->key.cta_btn"),
            'cta_btn_link' => setting_get("$this->key.cta_btn_link"),

            // footer
            'footer_visible' => setting_get("$this->key.footer_visible"),
            'footer_title' => setting_get("$this->key.footer_title"),
            'footer_title_image' => setting_get("$this->key.footer_title_image"),
            'footer_title_image_link' => url($this->image_folder . '/' . setting_get("$this->key.footer_title_image")),

            // footer social media
            'footer_sosmed_x' => setting_get("$this->key.footer_sosmed_x"),
            'footer_sosmed_facebook' => setting_get("$this->key.footer_sosmed_facebook"),
            'footer_sosmed_tiktok' => setting_get("$this->key.footer_sosmed_tiktok"),
            'footer_sosmed_instagram' => setting_get("$this->key.footer_sosmed_instagram"),
            'footer_sosmed_wa' => setting_get("$this->key.footer_sosmed_wa"),

            // footer address
            'footer_address' => setting_get("$this->key.footer_address"),
            'footer_address_title' => setting_get("$this->key.footer_address_title"),

            // footer contact
            'footer_contact_title' => setting_get("$this->key.footer_contact_title"),

            // footer contact email
            'footer_contact_email_1' => setting_get("$this->key.footer_contact_email_1"),
            'footer_contact_email_2' => setting_get("$this->key.footer_contact_email_2"),
            'footer_contact_email_3' => setting_get("$this->key.footer_contact_email_3"),
            'footer_contact_email_4' => setting_get("$this->key.footer_contact_email_4"),

            // footer contact whatsapp
            'footer_contact_whatsapp_1_name' => setting_get("$this->key.footer_contact_whatsapp_1_name"),
            'footer_contact_whatsapp_1_no' => setting_get("$this->key.footer_contact_whatsapp_1_no"),
            'footer_contact_whatsapp_2_name' => setting_get("$this->key.footer_contact_whatsapp_2_name"),
            'footer_contact_whatsapp_2_no' => setting_get("$this->key.footer_contact_whatsapp_2_no"),
            'footer_contact_telp_1_name' => setting_get("$this->key.footer_contact_telp_1_name"),
            'footer_contact_telp_1_no' => setting_get("$this->key.footer_contact_telp_1_no"),
            'footer_contact_telp_2_name' => setting_get("$this->key.footer_contact_telp_2_name"),
            'footer_contact_telp_2_no' => setting_get("$this->key.footer_contact_telp_2_no"),
        ];

        return (object) $setting;
    }
}
