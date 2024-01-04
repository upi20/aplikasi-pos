<?php

namespace App\Http\Controllers\Admin\Latsar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Latsar\Absensi\Peserta as AbsensiPeserta;
use App\Models\Latsar\BudiPekerti\Peserta as BudiPekertiPeserta;
use App\Models\Latsar\Keaktifan\Peserta as KeaktifanPeserta;
use App\Models\Latsar\Kuis\Peserta as KuisPeserta;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\Tugas\Peserta;

class SPKController extends Controller
{
    public function index(Request $request)
    {
        $datatable = $this->datatable($request);
        $kriteria = $this->get_kriteria();
        $page_attr = adminBreadcumb(h_prefix());
        $angkatans = LatsarPeserta::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');

        $view = path_view('pages.admin.latsar.spk.alternatif');
        $data = compact('page_attr', 'view', 'kriteria', 'datatable', 'angkatans', 'latsars', 'latsar_id', 'angkatan');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function kriteria(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix());
        $kriteria = $this->get_kriteria();
        $view = path_view('pages.admin.latsar.spk.kriteria');
        $data = compact('page_attr', 'view', 'kriteria');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function perhitungan(Request $request)
    {
        $kriteria = $this->get_kriteria();
        $page_attr = adminBreadcumb(h_prefix());
        $saw = $this->saw($request);
        $wp = $this->wp($request);
        $angkatans = LatsarPeserta::distinct()->orderBy('angkatan', 'desc')->pluck('angkatan');
        $latsars = Latsar::orderBy('dibuka', 'desc')->orderBy('nama')->get();
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');

        $view = path_view('pages.admin.latsar.spk.perhitungan');
        $data = compact('page_attr', 'view', 'kriteria', 'page_attr', 'saw', 'wp', 'angkatans', 'latsars', 'latsar_id', 'angkatan');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        $latsar_id = $request->latsar_id ?? setting_get('latsar.pendaftaran.latsar_id');
        $angkatan = $request->angkatan ?? setting_get('latsar.pendaftaran.angkatan');
        $request->{'latsar_id'} = $latsar_id;
        $request->{'angkatan'} = $angkatan;

        // get semua data
        $pesertas = LatsarPeserta::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('peserta_id')->get();
        $peserta_absensi = AbsensiPeserta::datatable($request);
        $peserta_kuis = KuisPeserta::datatable($request);
        $peserta_keaktifan = KeaktifanPeserta::datatable($request);
        $peserta_budi_pekerti = BudiPekertiPeserta::datatable($request);
        $peserta_tugas = Peserta::datatable($request);

        // 1 data alternatif
        $alternatifs = [];
        foreach ($pesertas as $i => $v) {
            // absensi
            $nilai = $peserta_absensi['body'][$i]['nilai_sum'];
            $count = count($peserta_absensi['body'][$i]['absensis']);
            $v->nilai_absensi = $count == 0 ? 0 : ($nilai / $count);
            $v->nilai_absensi_str = "$nilai / $count";
            $jumlah = $v->nilai_absensi;
            $jumlah_str = $v->nilai_absensi;

            // kuis
            $nilai = $peserta_kuis['body'][$i]['nilai_sum'];
            $count = count($peserta_kuis['body'][$i]['kuises']);
            $v->nilai_kuis = $count == 0 ? 0 : ($nilai / $count);
            $v->nilai_kuis_str = "$nilai / $count";
            $jumlah += $v->nilai_kuis;
            $jumlah_str .= " + {$v->nilai_kuis}";

            // budi_pekerti
            $nilai = $peserta_budi_pekerti['body'][$i]['nilai_sum'];
            $count = count($peserta_budi_pekerti['body'][$i]['budi_pekerties']);
            $v->nilai_budi_pekerti = $count == 0 ? 0 : ($nilai / $count);
            $v->nilai_budi_pekerti_str = "$nilai / $count";
            $jumlah += $v->nilai_budi_pekerti;
            $jumlah_str .= " + {$v->nilai_budi_pekerti}";

            // keaktifan
            $nilai = $peserta_keaktifan['body'][$i]['nilai_sum'];
            $count = count($peserta_keaktifan['body'][$i]['keaktifanes']);
            $v->nilai_keaktifan = $count == 0 ? 0 : ($nilai / $count);
            $v->nilai_keaktifan_str = "$nilai / $count";
            $jumlah += $v->nilai_keaktifan;
            $jumlah_str .= " + {$v->nilai_keaktifan}";

            // tugas
            $nilai = $peserta_tugas['body'][$i]['nilai_sum'];
            $count = count($peserta_tugas['body'][$i]['tugases']);
            $v->nilai_tugas = $count == 0 ? 0 : ($nilai / $count);
            $v->nilai_tugas_str = "$nilai / $count";
            $jumlah += $v->nilai_tugas;
            $jumlah_str .= " + {$v->nilai_tugas}";

            // biodata
            $v->nama = $peserta_absensi['body'][$i]['nama'];
            $v->email = $peserta_absensi['body'][$i]['email'];
            $v->nopeserta = $peserta_absensi['body'][$i]['nopeserta'];
            $v->jumlah = $jumlah;
            $v->jumlah_str = $jumlah_str;

            $alternatifs[] = $v;
        }

        return $alternatifs;
    }

    public function get_kriteria()
    {
        $kriteria['absensi']['bobot'] = setting_get('latsar.spk.kriteria.absensi.bobot', 25);
        $kriteria['absensi']['nama'] = setting_get('latsar.spk.kriteria.absensi.nama', 'Absensi');
        $kriteria['kuis']['bobot'] = setting_get('latsar.spk.kriteria.kuis.bobot', 25);
        $kriteria['kuis']['nama'] = setting_get('latsar.spk.kriteria.kuis.nama', 'Kuis');
        $kriteria['budi_pekerti']['bobot'] = setting_get('latsar.spk.kriteria.budi_pekerti.bobot', 25);
        $kriteria['budi_pekerti']['nama'] = setting_get('latsar.spk.kriteria.budi_pekerti.nama', 'Budi Pekerti');
        $kriteria['keaktifan']['bobot'] = setting_get('latsar.spk.kriteria.keaktifan.bobot', 25);
        $kriteria['keaktifan']['nama'] = setting_get('latsar.spk.kriteria.keaktifan.nama', 'Keaktifan');
        $kriteria['tugas']['bobot'] = setting_get('latsar.spk.kriteria.tugas.bobot', 25);
        $kriteria['tugas']['nama'] = setting_get('latsar.spk.kriteria.tugas.nama', 'Tugas');

        return $kriteria;
    }

    public function set_kriteria(Request $request)
    {
        setting_set('latsar.spk.kriteria.absensi.bobot', $request->absensi);
        setting_set('latsar.spk.kriteria.kuis.bobot', $request->kuis);
        setting_set('latsar.spk.kriteria.budi_pekerti.bobot', $request->budi_pekerti);
        setting_set('latsar.spk.kriteria.keaktifan.bobot', $request->keaktifan);
        setting_set('latsar.spk.kriteria.tugas.bobot', $request->tugas);

        $kriteria = $this->get_kriteria();
        return response()->json($kriteria);
    }

    public function saw(Request $request)
    {
        $index = 0;
        $hitung = [];

        // 1. Membuat matriks keputusan
        $header = $this->get_kriteria();
        $body = $this->datatable($request);
        $body = json_encode($body);
        $body = json_decode($body, true);

        // 1.1. Mengambil nilai max dari tiap2 tahapan
        // data max
        $max_absensi = 0;
        $max_kuis = 0;
        $max_budi_pekerti = 0;
        $max_keaktifan = 0;
        $max_tugas = 0;
        foreach ($body as $b) {
            $max_absensi = $b['nilai_absensi'] > $max_absensi ? $b['nilai_absensi'] : $max_absensi;
            $max_kuis = $b['nilai_kuis'] > $max_kuis ? $b['nilai_kuis'] : $max_kuis;
            $max_budi_pekerti = $b['nilai_budi_pekerti'] > $max_budi_pekerti ? $b['nilai_budi_pekerti'] : $max_budi_pekerti;
            $max_keaktifan = $b['nilai_keaktifan'] > $max_keaktifan ? $b['nilai_keaktifan'] : $max_keaktifan;
            $max_tugas = $b['nilai_tugas'] > $max_tugas ? $b['nilai_tugas'] : $max_tugas;
        }

        $max = [
            'absensi' => $max_absensi,
            'kuis' => $max_kuis,
            'budi_pekerti' => $max_budi_pekerti,
            'keaktifan' => $max_keaktifan,
            'tugas' => $max_tugas,
        ];

        $matirk_keputusan = [
            'header' => $header,
            'body' => $body,
            'max' => $max,
        ];
        $hitung[$index++] = $matirk_keputusan;

        // 2. Dibagi nilai tertinggi
        $nilai_tertinggi_body = [];
        foreach ($hitung[$index - 1]['body'] as $body) {
            foreach (['absensi', 'kuis', 'budi_pekerti', 'keaktifan', 'tugas'] as $key) {
                $max = $hitung[$index - 1]['max'][$key];
                $nilai = $body["nilai_$key"];
                $body["nilai_{$key}_str"] = "{$nilai}/{$max}";
                $body["nilai_{$key}"] = $max == 0 ? 0 : ($nilai / $max);
            }
            $nilai_tertinggi_body[] = $body;
        }
        $nilai_tertinggi = $hitung[$index - 1];
        $nilai_tertinggi['body'] = $nilai_tertinggi_body;
        $hitung[$index++] = $nilai_tertinggi;

        // 3. Dikali bobot tahapan
        $bobot_body = [];
        $total_deviasi = 0;
        foreach ($hitung[$index - 1]['body'] as $body) {
            $total = 0;
            $total_str = "";
            foreach (['absensi', 'kuis', 'budi_pekerti', 'keaktifan', 'tugas'] as $key) {
                $bobot = $header[$key]['bobot'] / 100;
                $nilai = $body["nilai_$key"];
                $body["nilai_{$key}_str"] = "{$nilai}*{$bobot}";
                $body["nilai_{$key}"] = $nilai * $bobot;

                $nilai = $body["nilai_{$key}"];
                $total += $nilai;
                $total_str .= (($total_str == '' ? '' : ' + ') . $nilai);
            }
            $body['total'] = $total;
            $body['total_str'] = "($total_str)";

            // hitung deviasi
            $S = $total;
            $total = $body['jumlah'];
            $body['deviasi_str'] = "($total - $S) ^ 2";
            $deviasi = ($total - $S) ^ 2;
            $body['deviasi'] = $deviasi;
            $total_deviasi += $deviasi;
            $bobot_body[] = $body;
        }

        $bobot = $hitung[$index - 1];
        $bobot['body'] = $bobot_body;
        $bobot['total_deviasi'] = $total_deviasi;
        $hitung[$index++] = $bobot;

        // 4. sortir by rank
        $collects = collect($bobot_body)->sortByDesc('total')->values()->all();
        $results = [];
        foreach ($collects as $k => $v) {
            $v['rank'] = $k + 1;
            $results[] = $v;
        }

        $sort = $hitung[$index - 1];
        $sort['body'] =  $results;
        $hitung[$index++] = $sort;

        return $hitung;
    }

    public function wp(Request $request)
    {
        $index = 0;
        $hitung = [];

        // 1. Membuat matriks keputusan
        $header = $this->get_kriteria();
        $body = $this->datatable($request);
        $body = json_encode($body);
        $body = json_decode($body, true);
        $keputusan = [
            'header' => $header,
            'body' => $body,
        ];
        $hitung[$index++] = $keputusan;

        // 2. Nilai asli tahapan di pangkat bobot tahapan
        $pangkat_body = [];
        $nilai_total = 0;
        foreach ($hitung[$index - 1]['body'] as $body) {
            $total = 0;
            $total_str = "";
            foreach (['absensi', 'kuis', 'budi_pekerti', 'keaktifan', 'tugas'] as $key) {
                $bobot = $header[$key]['bobot'] / 100;
                $nilai = $body["nilai_$key"];
                $pangkat = pow($nilai, $bobot);

                // jadi
                $body["nilai_{$key}_str"] = "{$nilai}^{$bobot}";
                $body["nilai_{$key}"] = $pangkat;

                // total
                $total_str .= (($total_str == "" ? "" : " * ") . $pangkat);
                $total = ($total == 0) ? $pangkat : ($total * $pangkat);
            }
            $body['total'] = $total;
            $body['total_str'] = $total_str;
            $pangkat_body[] = $body;
            $nilai_total += $total;
        }
        $pangkat = $hitung[$index - 1];
        $pangkat['body'] = $pangkat_body;
        $pangkat['total'] = $nilai_total;
        $hitung[$index++] = $pangkat;

        // 3. Nilai vektor s per nomor peserta  dibagi  Jumlah seluruh nilai vektor S
        $bobot_body = [];
        $total_deviasi = 0;
        foreach ($hitung[$index - 1]['body'] as $body) {
            $nilai_total = $hitung[$index - 1]['total'];
            $nilai = $body['total'];

            $body['total'] = $nilai_total == 0 ? 0 : ($nilai / $nilai_total);
            $body['total_str'] = "{$nilai}/{$nilai_total}";

            // hitung deviasi
            $S = $body['total'];
            $total = $body['jumlah'];
            $body['deviasi_str'] = "($total - $S) ^ 2";
            $deviasi = ($total - $S) ^ 2;
            $body['deviasi'] = $deviasi;
            $total_deviasi += $deviasi;
            $bobot_body[] = $body;
        }

        // 4. sortir by rank
        $collects = collect($bobot_body)->sortByDesc('total')->values()->all();
        $results = [];
        foreach ($collects as $k => $v) {
            $v['rank'] = $k + 1;
            $results[] = $v;
        }

        $sort = $hitung[$index - 1];
        $sort['body'] =  $results;
        $hitung[$index++] = $sort;

        return $hitung;
    }
}
