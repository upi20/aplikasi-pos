<?php

namespace App\Http\Controllers\Admin\Latsar\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Absensi\Kegiatan;
use App\Models\Latsar\Absensi\Peserta;
use App\Models\Latsar\Latsar;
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
        $angkatans = Kegiatan::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $view = path_view('pages.admin.latsar.absensi.peserta');
        $data = compact('page_attr', 'view', 'angkatans', 'latsars');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function select2_kegiatan(Request $request)
    {
        try {
            $t_latsar = Latsar::tableName;
            $table = Kegiatan::tableName;
            $text = DB::raw("concat($table.angkatan, ' | ', $t_latsar.nama, ' | ', $table.nama) as text");
            if ($request->angkatan == null && $request->latsar_id != null) $text = DB::raw("concat($table.angkatan, ' | ', $table.nama) as text");
            if ($request->angkatan != null && $request->latsar_id == null) $text = DB::raw("concat($t_latsar.nama, ' | ', $table.nama) as text");
            if ($request->angkatan != null && $request->latsar_id != null) $text = DB::raw("$table.nama as text"); //

            $model = Kegiatan::select([DB::raw("$table.id"), $text])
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
                $result = array_merge([['id' => '', 'text' => 'Semua Kegiatan']], $result);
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

    public function find(Request $request)
    {
        return Peserta::dataEdit($request->peserta_id, $request->latsar_id, $request->angkatan);
    }

    public function update(Request $request)
    {
        $peserta_id = $request->id;
        $angkatan = $request->angkatan;
        $peserta_latsar_id = $request->peserta_latsar_id;
        $latsar_id = $request->latsar_id;
        DB::beginTransaction();
        foreach ($request->ids as $kegiatan_id => $nilai_id) {
            $in_waktu = $request->nilais_waktu[$kegiatan_id];
            $in_catatan = $request->nilais_catatan[$kegiatan_id];
            $in_nilai = null;

            // hapus nilai
            if (is_null($in_waktu) && is_null($in_catatan)) {
                if ($nilai_id != null) Peserta::find($nilai_id)->delete();
                continue;
            }

            if (is_null($in_nilai)) {
                $in_nilai = Kegiatan::getNilai($in_waktu);
            }

            // update insert
            if ($nilai_id != null) {
                $nilai = Peserta::find($nilai_id);
            }
            // insert
            else {
                $nilai = new Peserta();
                $nilai->latsar_id = $latsar_id;
                $nilai->peserta_id = $peserta_id;
                $nilai->kegiatan_id = $kegiatan_id;
                $nilai->peserta_latsar_id = $peserta_latsar_id;
                $nilai->angkatan = $angkatan;
            }
            $nilai->catatan = $in_catatan;
            $nilai->waktu = $in_waktu;
            $nilai->nilai = $in_nilai;
            if (is_null($in_waktu) && $in_catatan != null) {
                $nilai->no = null;
                $nilai->nilai = 0;
            }
            $nilai->save();
        }

        foreach ($request->ids as $kegiatan_id => $nilai_id) {
            // refresh ke no
            $gets = Peserta::where('latsar_id', $latsar_id)
                ->where('kegiatan_id', $kegiatan_id)->whereNotNull('waktu')->orderBy('waktu')->get();
            foreach ($gets as $k => $nilai) {
                if ($k == 0) {
                    $nilai->nilai = 100;
                }
                if ($nilai->nilai == 100 && $k != 0) {
                    $nilai->nilai = Kegiatan::getNilai($nilai->waktu);
                }
                $nilai->no = $k + 1;
                $nilai->save();
            }
        }

        DB::commit();

        return response()->json();
    }
}
