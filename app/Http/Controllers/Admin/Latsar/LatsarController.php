<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Helpers\Summernote;
use App\Http\Controllers\Controller;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class LatsarController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string'],
        'kode' => ['required', 'string', 'unique:' . Latsar::tableName],
        'angkatan_sekarang' => ['required', 'integer'],
        'dibuka' => ['required', 'integer'],
        'deskripsi' => ['nullable', 'string'],
    ];

    private $image_folder = Latsar::image_folder;

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Latsar::datatable($request);
        }
        $image_folder = $this->image_folder;
        $page_attr = adminBreadcumb(h_prefix());

        $image_folder = $this->image_folder;

        $view = path_view('pages.admin.latsar.latsar');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Latsar();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
            }
            $model->foto = $foto;
            $model->nama = $request->nama;
            $model->kode = $request->kode;
            $model->angkatan_sekarang = $request->angkatan_sekarang;
            $model->dibuka = $request->dibuka;
            $deskripsi = Summernote::insert($request->deskripsi ?? '<p></p>', $this->image_folder);
            $model->deskripsi = $deskripsi->html;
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
            $this->validate_model['kode'] = ['required', 'string', 'unique:' . Latsar::tableName . ',kode,' . $model->id];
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
            $model->nama = $request->nama;
            $model->kode = $request->kode;
            $model->angkatan_sekarang = $request->angkatan_sekarang;
            $model->dibuka = $request->dibuka;
            $deskripsi = Summernote::update($request->deskripsi, $this->image_folder, '');
            $model->deskripsi = $deskripsi->html;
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
            // jika sudah digunakan maka tidak boleh dihapus
            if ($model->daftar()->count() > 0) {
                return response()->json(['message' => 'Data ini tidak dapat dihapus karena sudah digunakan di tempat lain.'], 400);
            }

            // delete foto
            if ($model->foto) {
                $path = public_path("$this->image_folder/$model->foto");
                delete_file($path);
            }

            $model->delete();
            Summernote::delete($model->deskripsi);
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
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Latsar::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
            }
            DB::commit();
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
        return Latsar::findOrFail($request->id);
    }
}
