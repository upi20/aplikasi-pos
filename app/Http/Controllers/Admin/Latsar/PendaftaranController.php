<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use App\Models\Address\Province;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Peserta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return PesertaDaftar::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = PesertaDaftar::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $provinces = Province::orderBy('name')->get();

        $view = path_view('pages.admin.latsar.pendaftaran');
        $data = compact('page_attr', 'view', 'provinces', 'angkatans', 'latsars');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function peserta_select2(Request $request)
    {
        try {
            $model = Peserta::select(['id', DB::raw("concat(nama, ' | ', email) as text")])
                ->whereRaw("(`nama` like '%$request->search%' or `email` like '%$request->search%')")
                ->orderBy('nama')
                ->limit(10);

            $result = $model->get()->toArray();
            if ($request->with_empty) {
                $result = array_merge([['id' => '', 'text' => 'Semua Peserta']], $result);
            }

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function delete(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) return response()->json(['message' => 'Data pendaftaran tidak valid'], 400);

                // cek apakah pendaftaran sudah lolos
                $lolos = LatsarPeserta::where('latsar_id', $daftar->latsar_id)
                    ->where('peserta_id', $daftar->peserta_id)
                    ->where('angkatan', $daftar->angkatan)->count();
                if ($lolos > 0) return response()->json(['message' => 'Pendaftaran tidak bisa di hapus karena, ada data pendaftar yang sudah lolos kurasi.'], 400);
                $peserta_origin = $daftar->peserta;

                // jika semua rintangan telah di lewati maka hapus data
                $daftar->delete();

                $peserta_origin->jml_daftar = PesertaDaftar::where('peserta_id', $peserta_origin->id)->count();
                $peserta_origin->save();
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

    public function insert(Request $request)
    {
        DB::beginTransaction();
        $angkatan = $request->angkatan;
        $latsar = Latsar::findOrFail($request->latsar_id);
        $peserta = Peserta::findOrFail($request->peserta_id);
        $peserta->nopeserta = Peserta::getNoPeserta($latsar);

        // simpan data pendaftaran ==============
        $daftar = new PesertaDaftar();
        $daftar->peserta_id = $peserta->id;
        $daftar->latsar_id = $latsar->id;
        $daftar->angkatan = $angkatan;
        $daftar->tanggal = date('Y-m-d');
        $daftar->nopeserta = $peserta->nopeserta;
        $daftar->save();

        // simpan data peserta ==================
        $carbon = Carbon::parse($peserta->tanggal_lahir);
        $age = $carbon->diff(Carbon::now());
        $peserta->usia_saat_daftar = $age->y;
        $peserta->jml_daftar = $peserta->jml_daftar + 1;
        $peserta->save();

        DB::commit();
        return response()->json();
    }

    public static function export(Request $request)
    {
        return PesertaDaftar::export($request);
    }
}
