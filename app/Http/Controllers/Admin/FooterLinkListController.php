<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use App\Models\FooterLinkList;

class FooterLinkListController extends Controller
{
    private $validate_model = [
        'urutan' => ['nullable', 'int'],
        'nama' => ['required', 'string', 'max:255'],
        'link' => ['nullable', 'string', 'max:255'],
        'tampilkan' => ['required', 'string', 'max:255'],
    ];

    private $key = FooterLinkList::settingKey;

    public function index(Request $request)
    {
        if (request()->ajax()) return  FooterLinkList::datatable($request);

        $page_attr = adminBreadcumb(h_prefix());
        $setting = $this->getSetting();
        $view = path_view('pages.admin.footer_link_list');
        $data = compact('page_attr', 'view', 'setting');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request)
    {
        try {
            $request->validate($this->validate_model);

            $model = new FooterLinkList();
            $urutan = $request->urutan ?? ((FooterLinkList::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->link = $request->link;
            $model->save();

            FooterLinkList::feClearCache();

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
            $model = FooterLinkList::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((FooterLinkList::max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;

            $model->nama = $request->nama;
            $model->tampilkan = $request->tampilkan;
            $model->link = $request->link;
            $model->save();

            FooterLinkList::feClearCache();

            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(FooterLinkList $model)
    {
        try {
            $model->delete();
            FooterLinkList::feClearCache();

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
                $return = $this->delete(FooterLinkList::find($id));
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
        return FooterLinkList::findOrFail($request->id);
    }

    public function perbaiki_urutan(Request $request)
    {
        return FooterLinkList::perbaiki_urutan();
    }

    public function setting(Request $request)
    {
        setting_set("$this->key.visible", $request->visible != null);
        setting_set("$this->key.max_per_line", $request->max_per_line);
        return response()->json([]);
    }

    public function getSetting()
    {
        return (object)[
            'visible' => setting_get("$this->key.visible"),
            'max_per_line' => setting_get("$this->key.max_per_line"),
        ];
    }
}
