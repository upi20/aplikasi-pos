<?php

namespace App\Http\Controllers\Admin\Latsar\Kuis;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Kuis\Kegiatan;
use App\Models\Latsar\Kuis\Soal;
use App\Models\Latsar\Latsar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class KegiatanController extends Controller
{
    private $validate_model = [
        'latsar_id' => ['required', 'integer'],
        'angkatan' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'tanggal' => ['required', 'date'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Kegiatan::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = Kegiatan::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.kuis.kegiatan');
        $data = compact('page_attr', 'view', 'latsars', 'angkatans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Kegiatan();
            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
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
            $model = Kegiatan::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));
            if ($model->dibuka == 1) {
                return response()->json(['message' => 'Kegiatan tidak boleh ubah karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
            }
            $model->latsar_id = $request->latsar_id;
            $model->angkatan = $request->angkatan;
            $model->nama = $request->nama;
            $model->tanggal = $request->tanggal;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Kegiatan $model): mixed
    {
        try {
            if ($model->dibuka == 1) {
                return response()->json(['message' => 'Kegiatan tidak boleh dihapus karena sedang dibuka, mohon untuk di tutup dahulu'], 400);
            }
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
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Kegiatan::find($id));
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
        return Kegiatan::findOrFail($request->id);
    }

    public function set_status(Request $request): mixed
    {
        try {
            $model = Kegiatan::findOrFail($request->id);
            $model->dibuka = $request->dibuka;
            $model->save();

            if ($request->dibuka == 1) {
                Soal::perbaiki_nomor($model);
                // set finish
                foreach ($model->pesertas ?? [] as $kuis) {
                    if ($kuis->no_posisi <= $model->jml_soal) {
                        $kuis->finish = 0;
                        $kuis->save();
                    }
                }
            } else {
                // set finish peserta
                foreach ($model->pesertas ?? [] as $kuis) {
                    $kuis->finish = 1;
                    $kuis->save();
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
}
