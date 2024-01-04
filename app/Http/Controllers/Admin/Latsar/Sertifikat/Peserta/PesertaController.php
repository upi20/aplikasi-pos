<?php

namespace App\Http\Controllers\Admin\Latsar\Sertifikat\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\Sertifikat\Peserta;
use App\Models\Latsar\Sertifikat\PesertaNilai;
use App\Models\Latsar\Sertifikat\Sertifikat;
use App\Models\Peserta as ModelsPeserta;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    public function index(Request $request, Sertifikat $sertifikat)
    {
        $page_attr = adminBreadcumb(h_prefix('sertifikat', min: 1), isChild: true, title: 'Daftar Peserta');
        $page_attr['navigation'] = h_prefix('sertifikat', min: 1);

        $view = path_view('pages.admin.latsar.sertifikat.peserta');
        $data = compact('page_attr', 'view', 'sertifikat');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return PesertaNilai::datatable($request);
    }

    public function download(Peserta $sertifikat)
    {
        return Peserta::download($sertifikat);
        exit();
    }

    public function delete(Peserta $model): mixed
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
                $return = $this->delete(Peserta::find($id));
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
        return Peserta::dataEdit(Peserta::findOrFail($request->peserta_id));
    }

    public function insert_modul(Request $request)
    {
        $sertifikat_id = $request->sertifikat_id;
        return Peserta::insert_modul($sertifikat_id);
    }

    public function update(Request $request)
    {
        $sertifikat_peserta_id = $request->id;

        DB::beginTransaction();
        foreach ($request->ids as $modul_id => $nilai_id) {
            $in_nilai = $request->nilais[$modul_id];

            // update
            if ($nilai_id != null) {
                $nilai = PesertaNilai::find($nilai_id);
                if ($in_nilai == null) {
                    $nilai->delete();
                    continue;
                }
            }
            // insert
            else {
                $nilai = new PesertaNilai();
                $nilai->modul_id = $modul_id;
                $nilai->sertifikat_peserta_id = $sertifikat_peserta_id;
            }
            if ($in_nilai == null) continue;
            $nilai->nilai = $in_nilai;
            $nilai->save();
        }
        DB::commit();

        return response()->json();
    }

    public function insert(Request $request)
    {
        DB::beginTransaction();
        $peserta_id = $request->peserta_id;
        $sertifikat_id = $request->sertifikat_id;

        // buat peserta sertifikat
        $pesertaSertifikat = new Peserta();
        $pesertaSertifikat->sertifikat_id = $sertifikat_id;
        $pesertaSertifikat->peserta_id = $peserta_id;
        $pesertaSertifikat->key = Peserta::makeKey();
        $pesertaSertifikat->save();

        // simpan nilai
        foreach ($request->ids as $modul_id => $nilai_id) {
            $in_nilai = $request->nilais[$modul_id];
            if ($in_nilai == null) continue;

            $nilai = new PesertaNilai();
            $nilai->modul_id = $modul_id;
            $nilai->sertifikat_peserta_id = $pesertaSertifikat->id;
            $nilai->nilai = $in_nilai;
            $nilai->save();
        }
        DB::commit();

        return response()->json();
    }

    public function select2_peserta(Request $request)
    {
        try {
            $search = $request->search;
            $notIn = Peserta::select(['peserta_id'])->get()->map(fn ($q) => $q->peserta_id);
            $sertifikat = Sertifikat::findOrFail($request->sertifikat_id);
            $t_peserta = ModelsPeserta::tableName;
            $t_p_latsar = LatsarPeserta::tableName;
            $results = ModelsPeserta::selectRaw("$t_peserta.id, $t_peserta.nama as text")->join($t_p_latsar, "$t_peserta.id", '=', "$t_p_latsar.peserta_id")
                ->where("$t_p_latsar.angkatan", $sertifikat->angkatan)
                ->where("$t_p_latsar.latsar_id", $sertifikat->latsar_id)
                ->whereNotIn("$t_peserta.id", $notIn)
                // pencarian
                ->whereRaw("(
                    $t_peserta.nopeserta like '%$search%' or
                    $t_peserta.nama like '%$search%' or
                    $t_peserta.email like '%$search%'
                )")
                ->get()->toArray();

            return response()->json(['results' => $results]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }
}
