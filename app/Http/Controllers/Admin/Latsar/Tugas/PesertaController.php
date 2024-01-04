<?php

namespace App\Http\Controllers\Admin\Latsar\Tugas;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Tugas\Kegiatan;
use App\Models\Latsar\Tugas\Peserta;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\Tugas\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Peserta::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = LatsarPeserta::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.tugas.peserta');
        $data = compact('page_attr', 'view', 'angkatans', 'latsars');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function select2_kegiatan(Request $request)
    {
        try {
            $t_latsar = Latsar::tableName;
            $table = Tugas::tableName;
            $text = DB::raw("concat($table.angkatan, ' | ', $t_latsar.nama, ' | ', $table.nama) as text");
            if ($request->angkatan == null && $request->latsar_id != null) $text = DB::raw("concat($table.angkatan, ' | ', $table.nama) as text");
            if ($request->angkatan != null && $request->latsar_id == null) $text = DB::raw("concat($t_latsar.nama, ' | ', $table.nama) as text");
            if ($request->angkatan != null && $request->latsar_id != null) $text = DB::raw("$table.nama as text"); //

            $model = Tugas::select([DB::raw("$table.id"), $text])
                ->whereRaw("($table.nama like '%$request->search%' or $table.id like '%$request->search%'  or $t_latsar.nama like '%$request->search%')")
                ->leftJoin($t_latsar, "$t_latsar.id", '=', "$table.latsar_id")
                ->orderBy("$table.tanggal")
                ->limit(100);

            if ($request->angkatan) {
                $model->where("$table.angkatan", '=', $request->angkatan);
            }

            if ($request->latsar_id) {
                $model->where("$table.latsar_id", '=', $request->latsar_id);
            }

            $result = $model->get()->toArray();
            if ($request->with_empty) {
                $result = array_merge([['id' => '', 'text' => 'Semua Tugas']], $result);
            }

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function format(Request $request)
    {
        return Peserta::format($request);
    }

    public function import(Request $request)
    {
        return Peserta::import($request);
    }

    public function find(Request $request)
    {
        return Peserta::dataEdit($request->peserta_id, $request->latsar_id, $request->angkatan);
    }

    public function update(Request $request)
    {
        $peserta_id = $request->id;
        $peserta_latsar_id = $request->peserta_latsar_id;
        $latsar_id = $request->latsar_id;

        DB::beginTransaction();
        foreach ($request->ids as $kegiatan_id => $nilai_id) {
            $in_nilai = $request->nilais[$kegiatan_id];

            // update insert
            if ($nilai_id != null) {
                $nilai = Peserta::find($nilai_id);
                if ($in_nilai == null) {
                    $nilai->delete();
                    continue;
                }
            }
            // insert
            else {
                $nilai = new Peserta();
                $nilai->latsar_id = $latsar_id;
                $nilai->peserta_id = $peserta_id;
                $nilai->kegiatan_id = $kegiatan_id;
                $nilai->peserta_latsar_id = $peserta_latsar_id;
            }
            $nilai->nilai = $in_nilai;
            $nilai->save();
        }
        DB::commit();

        return response()->json();
    }
}
