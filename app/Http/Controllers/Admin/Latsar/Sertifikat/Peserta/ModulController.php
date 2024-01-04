<?php

namespace App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Absensi\Kegiatan as AbsensiKegiatan;
use App\Models\Latsar\Absensi\Peserta;
use App\Models\Latsar\Sertifikat\Modul;
use App\Models\Latsar\Sertifikat\PesertaNilai;
use App\Models\Latsar\Sertifikat\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class ModulController extends Controller
{
    private $validate_model = [
        'sertifikat_id' => ['required', 'integer'],
        'absensi_id' => ['required', 'integer'],
        'nama' => ['required', 'string'],
        'nilai_jpl' => ['required', 'integer'],
    ];

    public function index(Request $request, Sertifikat $sertifikat)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'sertifikat', min: 2), isChild: true, title: 'Daftar Modul');
        $page_attr['navigation'] = h_prefix(param: 'sertifikat', min: 2);
        $absensis = AbsensiKegiatan::where('latsar_id', $sertifikat->latsar_id)->where('angkatan', $sertifikat->angkatan)->orderBy('tanggal')->get();
        $view = path_view('pages.admin.latsar.sertifikat.modul');
        $data = compact('page_attr', 'view', 'sertifikat', 'absensis');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return Modul::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $cek = Modul::where('sertifikat_id', $request->sertifikat_id)->where('absensi_id', $request->absensi_id)->count();
            if ($cek > 0) {
                return response()->json(['message' => 'Maaf data absen sudah digunakan'], 400);
            }
            $request->validate($this->validate_model);

            DB::beginTransaction();
            $model = new Modul();
            $model->sertifikat_id = $request->sertifikat_id;
            $model->absensi_id = $request->absensi_id;
            $model->nama = $request->nama;
            $model->nilai_jpl = $request->nilai_jpl;
            $model->save();

            // tambah nilai untuk peserta
            PesertaNilai::insertNilaiByModul(
                $model,
                $model->sertifikat,
                $model->absensi
            );

            DB::commit();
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
            $model = Modul::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));


            DB::beginTransaction();
            $cek = Modul::where('sertifikat_id', $request->sertifikat_id)->where('absensi_id', $request->absensi_id)->whereNot('id', $request->id)->count();
            if ($cek > 0) {
                return response()->json(['message' => 'Maaf data absen sudah digunakan'], 400);
            }

            $nilai_lama = $model->nilai_jpl;
            $model->sertifikat_id = $request->sertifikat_id;
            $model->absensi_id = $request->absensi_id;
            $model->nama = $request->nama;
            $model->nilai_jpl = $request->nilai_jpl;
            $model->save();

            // ubah nilai untuk peserta
            PesertaNilai::updateNilaiByModul(
                $model,
                $model->sertifikat,
                $nilai_lama
            );
            DB::commit();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Modul $model): mixed
    {
        try {
            DB::beginTransaction();
            $model->peserta_nilais()->delete();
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
                $return = $this->delete(Modul::find($id));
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
        return Modul::findOrFail($request->id);
    }
}
