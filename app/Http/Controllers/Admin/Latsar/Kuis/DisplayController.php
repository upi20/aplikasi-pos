<?php

namespace App\Http\Controllers\Admin\Latsar\Kuis;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Absensi\Kegiatan as AbsensiKegiatan;
use App\Models\Latsar\Absensi\Peserta as AbsensiPeserta;
use App\Models\Latsar\Kuis\Kegiatan;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisplayController extends Controller
{

    public function index(Request $request, Kegiatan $kegiatan)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'kegiatan', min: 2), isChild: true);
        $page_attr['navigation'] = h_prefix(param: 'kegiatan', min: 2);
        $route = route(h_prefix('get_data', min: 1), $kegiatan->slug);
        $view = path_view('pages.admin.latsar.kuis.display');
        $data = compact('page_attr', 'view', 'kegiatan', 'route');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function get_data(Request $request, Kegiatan $kegiatan)
    {
        DB::beginTransaction();
        $max = $kegiatan->pesertas()->select([DB::raw('max(jml_soal_benar+jml_soal_salah) as dijawab'), DB::raw('max(nilai_benar) as nilai_benar')])->first();
        $maxDijawab = 0;
        $maxNilaiBenar = 0;
        $jml_soal = $kegiatan->jml_soal;

        if ($max != null) {
            $maxDijawab = $max->dijawab;
            $maxNilaiBenar = $max->nilai_benar;
        }

        // mencari posisi tertinggi pengerjaan soal
        $posisi = 0;
        if ($jml_soal != 0 && $maxDijawab != 0) $posisi = ($maxDijawab / $jml_soal);

        $nilais = $kegiatan->pesertas()->select(['id', 'nilai_benar', 'peserta_id'])->with(['peserta' => function ($query) {
            // mengambil data peserta
            $query->with(['user' => function ($q) {
                $q->select(['foto', 'id']);
            }]);
            $query->select(['id', 'user_id', 'nama']);
        }])->orderBy('nilai_benar', 'desc')->get();

        $results = [];
        foreach ($nilais as $k => $nilai) {
            $benar = 0;
            $salah = 0;
            if ($maxNilaiBenar != 0) {
                $benar = (($nilai->nilai_benar * $posisi) / $maxNilaiBenar) * 100;
                $salah = 0;
            }
            $results[] = [
                'foto' => $nilai->peserta->user->fotoUrl(),
                'nama' => $nilai->peserta->nama,
                'benar' => $benar,
                'salah' => $salah,
                'total' => $nilai->nilai_benar,
            ];
        }
        DB::commit();
        return $results;
    }

    public function waiting(Request $request, Kegiatan $kegiatan)
    {
        $page_attr = adminBreadcumb(h_prefix(param: 'kegiatan', min: 3), isChild: true);
        $page_attr['navigation'] = h_prefix(param: 'kegiatan', min: 3);
        $route = route(h_prefix('waiting_get_data', min: 2), $kegiatan->slug);
        $view = path_view('pages.admin.latsar.kuis.waiting');
        $data = compact('page_attr', 'view', 'kegiatan', 'route');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function waiting_get_data(Request $request, Kegiatan $kegiatan)
    {

        // ambil data peserta id
        $nilais = $kegiatan->pesertas()->select(['peserta_id'])->get();
        $pesertas = LatsarPeserta::select(['id', 'peserta_id'])->with(['peserta' => function ($query) {
            // mengambil data peserta
            $query->with(['user' => function ($q) {
                $q->select(['foto', 'id']);
            }]);
            $query->select(['id', 'user_id', 'nama']);
        }])->whereLatsarId($kegiatan->latsar_id)->whereAngkatan($kegiatan->angkatan)->get();

        $total_peserta = $pesertas->count();
        $total_masuk = $nilais->count();
        $persen = ($total_masuk > 0 && $total_peserta > 0) ? (($total_masuk / $total_peserta) * 100) : 0;

        $masuks = $nilais->map(function ($e) {
            return $e->peserta_id;
        })->toArray();


        $inside = [];
        $outside = [];
        $results = [];
        foreach ($pesertas as $peserta) {
            $in = in_array($peserta->peserta_id, $masuks);
            $result = [
                'peserta_id' => $peserta->peserta_id,
                'foto' => $peserta->peserta->user->fotoUrl(),
                'nama' => $peserta->peserta->nama,
                'in' => $in,
                'ket' => $peserta->peserta->blokir ? 'Peserta diblokir' : null,
            ];

            if ($in) {
                $inside[] = $result;
            } else {
                $outside[] = $result;
            }
        }

        // tambah keterangan jika tidak ada di absensi
        $check_absensi = AbsensiKegiatan::select(['id'])->where('latsar_id', $kegiatan->latsar_id)->where('angkatan', $kegiatan->angkatan)->where('tanggal', $kegiatan->tanggal)->first();
        if ($check_absensi != null) {
            $in_absensi = AbsensiPeserta::select(['peserta_id'])->where('kegiatan_id', $check_absensi->id)->get()->map(function ($e) {
                return $e->peserta_id;
            })->toArray();
            $hadir = [];
            $tidak_hadir = [];
            foreach ($outside as $out) {
                if (!in_array($out['peserta_id'], $in_absensi)) {
                    $out['ket'] = "Tidak hadir";
                    $tidak_hadir[] = $out;
                } else {
                    $hadir[] = $out;
                }
            }

            $outside = array_merge($hadir, $tidak_hadir);
        }

        // satukan
        $datas = array_merge($outside, $inside);

        $res = compact('datas', 'total_peserta', 'total_masuk', 'persen');
        return response()->json($res);
    }

    public function set_dibuka(Request $request)
    {
        DB::beginTransaction();
        $kegiatan = Kegiatan::find($request->kegiatan_id);
        $kegiatan->dibuka = $request->dibuka;
        $kegiatan->save();

        // jika ditutup maka simpan nilai
        if ($kegiatan->dibuka == 0) $kegiatan->simpanNilaiPeserta();

        DB::commit();
        return response()->json($kegiatan);
    }
}
