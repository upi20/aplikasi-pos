<?php

namespace App\Http\Controllers\Admin\Latsar\Tugas;

use App\Http\Controllers\Controller;
use App\Models\Latsar\Tugas\Peserta;
use App\Models\Latsar\Tugas\PesertaSubmit;
use App\Models\Latsar\Tugas\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function peserta(Request $request, Tugas $tugas)
    {
        $page_attr = adminBreadcumb(h_prefix('kegiatan', min: 3), title: "Peserta", isChild: true);
        $page_attr['navigation'] = h_prefix('kegiatan', min: 3);
        $view = path_view('pages.admin.latsar.tugas.penilaian.penilaian');
        $data = compact('page_attr', 'view', 'tugas');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return Peserta::datatable($request);
    }

    public function peserta_detail(Request $request, Peserta $peserta)
    {
        $pesertaTugas = $peserta;
        $tugas = $peserta->tugas;
        $peserta = $peserta->peserta;
        $submits = PesertaSubmit::where('tugas_id', $pesertaTugas->id)->orderBy('waktu', 'desc')->get();
        $page_attr = adminBreadcumb(h_prefix('kegiatan', min: 4), title: $peserta->nama, isChild: true, addbreadcrumbs: [['name' => $tugas->nama, 'url' => [h_prefix('peserta', min: 3), $tugas->slug]]]);
        $page_attr['navigation'] = h_prefix('kegiatan', min: 4);
        $view = path_view('pages.admin.latsar.tugas.penilaian.periksa');

        $bisaKirimTugas = $pesertaTugas->status == 0 && $submits->count();

        $data = compact('page_attr', 'view', 'peserta', 'tugas', 'submits', 'bisaKirimTugas', 'pesertaTugas');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function submit(Request $request)
    {

        DB::beginTransaction();
        $tugasPeserta = Peserta::findOrFail($request->tugas_id);
        $status = $request->status;
        // simpan submit
        $submit = PesertaSubmit::where('tugas_id', $tugasPeserta->id)->orderBy('waktu', 'desc')->first();;
        $submit->status = $status == 2 ? 1 : 2; // 1 diterima 2 ditolak
        $submit->status_catatan = $request->catatan;
        $submit->status_oleh = auth()->user()->id;
        $submit->status_waktu = now();
        $submit->save();

        // submit parent
        $tugasPeserta->status = $status; // 1 revisi 2 dinilai
        $tugasPeserta->status_waktu = now();

        // jika diterima/dinilai
        if ($status == 2) {
            $tugas = $tugasPeserta->tugas;

            // cek jenis
            if ($tugas->kode == 'nib') {
                $peserta = $tugasPeserta->peserta;
                $peserta->nib = $submit->nilai_khusus;
                $peserta->save();
            } else if ($tugas->kode == 'compro') {
                $peserta = $tugasPeserta->peserta;
                $peserta->compro = $submit->lampiran;
                $peserta->save();
            }

            // tambah nilai
            $nilai_pertama = $tugas->nilai_pertama ? $tugas->nilai_pertama : 0;
            $nilai = $request->nilai ? $request->nilai : 0;
            $tugasPeserta->nilai = $nilai_pertama + $nilai;
        }

        $tugasPeserta->save();

        DB::commit();
        return response()->json();
    }

    public function batal(Request $request)
    {
        $submit = PesertaSubmit::findOrFail($request->submit_id);

        // pindahkan variable
        $tugas = $submit->tugasPeserta;
        DB::beginTransaction();

        // jika status nya belum diproses
        if ($submit->status == 0) return response()->json(['message' => 'Penyerahan tidak bisa dibatalkan karena belum direview.'], 401);

        // jika status nya belum diproses
        if ($tugas->tugas->dibuka != 1) return response()->json(['message' => 'Penyerahan tidak bisa dibatalkan karena tugas ditutup.'], 401);

        // ubah data
        $submit->status = 0;
        $submit->status_catatan = null;
        $submit->status_oleh = null;
        $submit->status_waktu = null;
        $submit->save();

        // tambah nilai
        $tugas->nilai = $tugas->tugas->nilai_pertama ? $tugas->tugas->nilai_pertama : 0;
        $tugas->status = 0;
        $tugas->save();

        DB::commit();
        return response()->json();
    }
}
