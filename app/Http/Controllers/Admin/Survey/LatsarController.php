<?php

namespace App\Http\Controllers\Admin\Survey;

use App\Http\Controllers\Controller;
use App\Models\Survey\Latsar;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class LatsarController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string', 'max:255'],
        'deskripsi' => ['nullable', 'string'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Latsar::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());

        $setting = (object)[
            'dibuka' => settings()->get('latsar.survey.dibuka', false),
        ];

        $view = path_view('pages.admin.survey.latsar');
        $data = compact('page_attr', 'setting', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Latsar();
            $model->nama = $request->nama;
            $model->deskripsi = $request->deskripsi;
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
            $model = Latsar::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $model->nama = $request->nama;
            $model->deskripsi = $request->deskripsi;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Latsar $model): mixed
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
                $return = $this->delete(Latsar::find($id));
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
        $model = Latsar::findOrFail($request->id);
        return response()->json($model);
    }
    public function export(Request $request)
    {
        return Latsar::export($request);
    }

    public function setting(Request $request)
    {
        settings()->set('latsar.survey.dibuka', $request->dibuka)->save();
        return response()->json();
    }
}
