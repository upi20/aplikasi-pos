<?php

namespace App\Http\Controllers\Admin\Latsar\Tugas;

use App\Helpers\Summernote;
use App\Http\Controllers\Controller;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Tugas\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class KegiatanController extends Controller
{
    private $validate_model = [
        'latsar_id' => ['required', 'integer'],
        'tanggal' => ['required', 'date'],
        'angkatan' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'deskripsi' => ['nullable', 'string'],
        'lampiran' => ['nullable'],
        'kode' => ['nullable', 'string'],
        'nilai_khusus' => ['required', 'int'],
        'nilai_khusus_title' => ['nullable', 'string'],
    ];

    protected $image_folder = Tugas::image_folder;
    protected $file_folder = Tugas::file_folder;

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Tugas::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = Tugas::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.tugas.kegiatan');
        $data = compact('page_attr', 'view', 'latsars', 'angkatans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 1), title: "Tambah", isChild: true);
        $page_attr['navigation'] = h_prefix(min: 1);
        $tugas = new Tugas();
        $tugas->setAllDataNull();
        $latsars = Latsar::orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.tugas.tambah');
        $isTambah = true;
        $data = compact(
            'page_attr',
            'view',
            'tugas',
            'latsars',
            'isTambah',
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function update(Request $request, Tugas $tugas)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 2), title: "Ubah", isChild: true);
        $page_attr['navigation'] = h_prefix(min: 2);
        $latsars = Latsar::orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.tugas.tambah');
        $isTambah = false;
        $data = compact(
            'page_attr',
            'view',
            'tugas',
            'latsars',
            'isTambah',
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function store(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);
            $isInsert = true;
            DB::beginTransaction();
            if (is_null($request->id)) {
                $model = new Tugas();
                $deskripsi = Summernote::insert($request->deskripsi ?? '<p></p>', $this->image_folder);
            } else {
                $model = Tugas::findOrFail($request->id);
                $deskripsi = Summernote::update($request->deskripsi, $this->image_folder, '');
                $isInsert = false;
            }

            $model->latsar_id = $request->latsar_id;
            $model->tanggal = $request->tanggal;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->kode = $request->kode;
            $model->nilai_khusus = $request->nilai_khusus;
            $model->nilai_pertama = $request->nilai_pertama;
            $model->nilai_khusus_title = $request->nilai_khusus_title;

            $model->deskripsi = $deskripsi->html;
            $model->dibuka = 1;

            // hapus lampiran
            if ($request->hapus_lampiran != null) {
                $old_file = $model->lampiran;
                if ($old_file) {
                    $path = public_path("$this->file_folder/$old_file");
                    delete_file($path);
                }

                $model->lampiran = null;
            }
            $model->save();

            // simpan data upload
            if ($file = $request->file('lampiran')) {
                $file_title = "lampiran-" . $model->slug . date('-YmdHis') . "." . $file->getClientOriginalExtension();
                $file->move(public_path($this->file_folder), $file_title);

                $old_file = $model->lampiran;

                // save foto
                $model->lampiran = $file_title;
                $model->save();

                // delete foto
                if ($old_file) {
                    $path = public_path("$this->file_folder/$old_file");
                    delete_file($path);
                }
            }

            $route = route(h_prefix($isInsert ? 'insert' : 'update', min: 2), $model->slug);

            DB::commit();
            return response()->json(['data' => $model, 'route' => $route]);
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Tugas $model): mixed
    {
        try {

            DB::beginTransaction();
            $model->delete();
            DB::commit();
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
                $return = $this->delete(Tugas::find($id));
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

    public function set_status(Request $request): mixed
    {
        try {
            $model = Tugas::findOrFail($request->id);
            $model->dibuka = $request->dibuka;
            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }
}
