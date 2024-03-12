<?php

namespace App\Http\Controllers\Admin\LandingPage;

use App\Http\Controllers\Controller;
use App\Models\LandingPage\Form;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class FormController extends Controller
{
    public $key = Form::settingKey;
    public function index(Request $request)
    {
        if (request()->ajax()) return $this->datatable($request);
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.landing_page.form');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function delete(Form $model): mixed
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
                $return = $this->delete(Form::find($id));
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

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null, true);
        setting_set("$this->key.title", $request->title, true);
        setting_set("$this->key.name_label", $request->name_label, true);
        setting_set("$this->key.email_label", $request->email_label, true);
        setting_set("$this->key.phone_label", $request->phone_label, true);
        setting_set("$this->key.submit_label", $request->submit_label, true);
        return response()->json([]);
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible", db: true),
            'title' => setting_get("$this->key.title", db: true),
            'name_label' => setting_get("$this->key.name_label", db: true),
            'email_label' => setting_get("$this->key.email_label", db: true),
            'phone_label' => setting_get("$this->key.phone_label", db: true),
            'submit_label' => setting_get("$this->key.submit_label", db: true),
        ];
    }

    private function datatable(Request $request)
    {
        $model = Form::query();
        return DataTables::eloquent($model)
            ->toJson();
    }
}
