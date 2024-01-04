<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Product\RecruitmentProcess;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class RecruitmentProcessController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
        'tampilkan' => ['required', 'string'],
    ];

    private $key = RecruitmentProcess::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return RecruitmentProcess::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.product.recruitment_process');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new RecruitmentProcess();
            $urutan = $request->urutan ?? ((RecruitmentProcess::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->deskripsi = $request->deskripsi;
            $model->save();

            RecruitmentProcess::feClearCache();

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
            $model = RecruitmentProcess::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((RecruitmentProcess::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->deskripsi = $request->deskripsi;
            $model->save();

            RecruitmentProcess::feClearCache();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(RecruitmentProcess $model): mixed
    {
        try {
            $model->delete();
            RecruitmentProcess::feClearCache();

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
                $return = $this->delete(RecruitmentProcess::find($id));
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
        return RecruitmentProcess::findOrFail($request->id);
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.title", $request->title);
        return response()->json([]);
    }

    public function perbaiki_urutan(Request $request)
    {
        return RecruitmentProcess::perbaiki_urutan();
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'title' => setting_get("$this->key.title"),
        ];
    }
}
