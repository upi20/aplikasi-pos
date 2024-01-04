<?php

namespace App\Http\Controllers\Admin\Latsar\Kurasi;

use App\Http\Controllers\Controller;
use App\Models\Address\Province;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class Tahapan2Controller extends Controller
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

        $view = path_view('pages.admin.latsar.kurasi.tahapan2');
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

    public function kurasi_lolos(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) continue;
                $this->kurasi_lolos_action($daftar);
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

    private function kurasi_lolos_action(PesertaDaftar $daftar)
    {

        // simpan pendaftar
        $daftar->status = 1;
        $daftar->kurasi_tahapan = 3;
        $daftar->status_catatan = null;
        $daftar->save();

        // simpan peserta
        $peserta_origin = $daftar->peserta;
        $cek = LatsarPeserta::where('latsar_id', $daftar->latsar_id)
            ->where('peserta_id', $daftar->peserta_id)
            ->where('angkatan', $daftar->angkatan)->count();
        if ($cek < 1) {
            $lulus = new LatsarPeserta();
            $lulus->latsar_id  = $daftar->latsar_id;
            $lulus->peserta_id  = $daftar->peserta_id;
            $lulus->angkatan  = $daftar->angkatan;
            $lulus->save();

            // simpan di peserta pusat
            $peserta_origin->kurasi_pernah_lulus = 1;
            $peserta_origin->kurasi_angkatan = $daftar->angkatan;
            $peserta_origin->kurasi_latsar = $daftar->latsar->nama;
            $peserta_origin->nopeserta = $daftar->nopeserta;
            $peserta_origin->save();
        }

        if (is_null($peserta_origin->nopeserta)) {
            $peserta_origin->nopeserta = $daftar->nopeserta;
            $peserta_origin->save();
        }

        return $daftar;
    }

    public function kurasi_tidak_lolos(Request $request)
    {
        try {
            $catatan = $request->catatan;
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $daftar = PesertaDaftar::find($id);
                if ($daftar == null) continue;
                $this->kurasi_tidak_lolos_action($daftar, $catatan);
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

    private function kurasi_tidak_lolos_action(PesertaDaftar $daftar, $catatan)
    {
        // simpan pendaftar
        $daftar->status = 2;
        $daftar->status_catatan = $catatan;
        $daftar->kurasi_tahapan = 2;
        $daftar->save();

        // delete
        $this->kurasi_delete_peserta_lolos($daftar);

        return true;
    }

    public function kurasi_delete_peserta_lolos(PesertaDaftar $daftar)
    {
        $peserta_origin = $daftar->peserta;
        // hapus peserta
        $cek = LatsarPeserta::where('latsar_id', $daftar->latsar_id)
            ->where('peserta_id', $daftar->peserta_id)
            ->where('angkatan', $daftar->angkatan)->first();

        if ($cek != null) {
            $cek->delete();
            $pernah_lulus = LatsarPeserta::with(['latsar'])->wherePesertaId($peserta_origin->id)->orderBy('angkatan', 'desc')->first();
            $latsar = is_null($pernah_lulus) ? null : ($pernah_lulus->latsar != null ? $pernah_lulus->latsar->nama : null);

            // simpan di peserta pusat
            if ($pernah_lulus) {
                $peserta_daftar_lulus = PesertaDaftar::where('latsar_id', $pernah_lulus->latsar_id)
                    ->where('peserta_id', $pernah_lulus->peserta_id)
                    ->where('angkatan', $pernah_lulus->angkatan)->first();
                $peserta_origin->nopeserta = $peserta_daftar_lulus->nopeserta;
            }
            $peserta_origin->kurasi_pernah_lulus = $pernah_lulus != null;
            $peserta_origin->kurasi_angkatan = is_null($pernah_lulus) ? null : $pernah_lulus->angkatan;
            $peserta_origin->kurasi_latsar = $latsar;
            $peserta_origin->jml_daftar = PesertaDaftar::where('peserta_id', $peserta_origin->id)->count();
            $peserta_origin->save();
        }
    }

    public function simpan_nilai(Request $request)
    {
        $daftar = PesertaDaftar::findOrFail($request->daftar_id);
        DB::beginTransaction();

        $daftar->nilai_alasan = $request->nilai_alasan;
        $daftar->nilai_usaha = $request->nilai_usaha;
        $daftar->nilai_pelatihan_dispora_sebelumnya = $request->nilai_pelatihan_dispora_sebelumnya;
        $daftar->nilai_pelatihan_lainnya = $request->nilai_pelatihan_lainnya;
        $daftar->nilai_tentang_diri = $request->nilai_tentang_diri;
        $daftar->nilai_impian = $request->nilai_impian;
        $daftar->nilai_wawasan_latsar = $request->nilai_wawasan_latsar;
        $daftar->nilai_harapan = $request->nilai_harapan;
        $daftar->nilai_satusatunya = $request->nilai_satusatunya;
        $daftar->nilai_jika_tidak_jadi_pengusaha = $request->nilai_jika_tidak_jadi_pengusaha;
        $daftar->nilai_bidang = $request->nilai_bidang;

        $total = 0;
        $total += $daftar->nilai_alasan ?? 0;
        $total += $daftar->nilai_usaha ?? 0;
        $total += $daftar->nilai_pelatihan_dispora_sebelumnya ?? 0;
        $total += $daftar->nilai_pelatihan_lainnya ?? 0;
        $total += $daftar->nilai_tentang_diri ?? 0;
        $total += $daftar->nilai_impian ?? 0;
        $total += $daftar->nilai_wawasan_latsar ?? 0;
        $total += $daftar->nilai_harapan ?? 0;
        $total += $daftar->nilai_satusatunya ?? 0;
        $total += $daftar->nilai_jika_tidak_jadi_pengusaha ?? 0;
        $total += $daftar->nilai_bidang ?? 0;

        $daftar->nilai_total = $total == 0 ? null : $total;

        $daftar->save();
        DB::commit();

        return response()->json($daftar);
    }

    public function bersedia(Request $request)
    {
        $daftar = PesertaDaftar::findOrFail($request->daftar_id);
        $daftar->bersedia = $request->bersedia;
        $daftar->save();
        return response()->json($daftar);
    }

    public static function export(Request $request)
    {
        return PesertaDaftar::export($request);
    }
}
