<?php

namespace App\Http\Controllers\Admin\BusinessMatching;

use App\Http\Controllers\Controller;
use App\Models\BusinessMatching\Pengunjung;
use App\Models\BusinessMatching\PengunjungTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class PengunjungController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) return Pengunjung::datatable($request);

        $page_attr = adminBreadcumb(h_prefix());

        $view = path_view('pages.admin.bm.pengunjung');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function tenant(Request $request, Pengunjung $pengunjung)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 2), addDashboard: true);
        $total = PengunjungTenant::wherePengunjungId($pengunjung->id)->sum('nilai_total');

        $view = path_view('pages.admin.bm.pengunjung_tenant');
        $data = compact('page_attr', 'view', 'pengunjung', 'total');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function tenant_datatable(Request $request)
    {
        return PengunjungTenant::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate(array_merge([
                'no_whatsapp' => ['required', 'no_whatsapp', 'unique:' . Pengunjung::tableName . ',no_whatsapp'],
            ], $this->validate_model));

            $model = new Pengunjung();
            $model->nama = $request->nama;
            // $model->email = $request->email;
            $model->no_whatsapp = $request->no_whatsapp;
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
            $model = Pengunjung::findOrFail($request->id);
            $request->validate(array_merge([
                'id' => ['required', 'int',],
                'no_whatsapp' => ['required', 'no_whatsapp', 'unique:' . Pengunjung::tableName . ',no_whatsapp,' . $model->id],
            ], $this->validate_model));

            $model->nama = $request->nama;
            // $model->email = $request->email;
            $model->no_whatsapp = $request->no_whatsapp;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Pengunjung $model): mixed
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
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Pengunjung::find($id));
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
        return Pengunjung::findOrFail($request->id);
    }

    public function export(Request $request)
    {
        return Pengunjung::export($request);
    }

    public function createDataDumy()
    {
        DB::beginTransaction();
        for ($i = 1; $i <= 1000; $i++) {
            $nama = fake()->name();
            $no_whatsapp = fake()->unique()->phoneNumber();

            $cek = Pengunjung::whereNoWhatsapp($no_whatsapp)->count();
            if ($cek > 0) continue;

            $pengunjung = new Pengunjung();
            $pengunjung->nama = $nama;
            $pengunjung->no_whatsapp = $no_whatsapp;
            $pengunjung->save();
        }
        DB::commit();
        dd("oke");
    }

    public function createPenilaian()
    {
        $pengunjungs = Pengunjung::all();

        $randNilai = function (): int {
            $a = [20, 50, 80];
            return $a[array_rand($a, 1)];
        };

        DB::beginTransaction();
        foreach ($pengunjungs as $pengunjung) {
            $a = [1, 1, 1, 2, 3, 4, 5, 6, 7, 1, 1, 1, 1, 1];
            $jml_nilai = $a[array_rand($a, 1)];
            for ($i = 0; $i < $jml_nilai; $i++) {
                $tenant_id = random_int(1, 96);

                $nilai = new PengunjungTenant();
                $nilai->pengunjung_id = $pengunjung->id;
                $nilai->tenant_id = $tenant_id;
                $nilai->waktu = now();
                $nilai->nilai_pelayanan = $randNilai();
                $nilai->nilai_produk = $randNilai();
                $nilai->nilai_promisi = $randNilai();
                $nilai->nilai_tampilan = $randNilai();
                $nilai->nilai_total = ($nilai->nilai_pelayanan + $nilai->nilai_produk + $nilai->nilai_promisi + $nilai->nilai_tampilan);
                $nilai->nilai_saran = fake()->paragraph(10);
                $nilai->save();
            }
        }

        DB::commit();
        dd("oke");
    }
}
