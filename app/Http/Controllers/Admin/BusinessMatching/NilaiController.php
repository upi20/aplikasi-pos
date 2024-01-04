<?php

namespace App\Http\Controllers\Admin\BusinessMatching;

use App\Http\Controllers\Controller;
use App\Models\BusinessMatching\Pengunjung;
use App\Models\BusinessMatching\PengunjungTenant;
use App\Models\BusinessMatching\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class NilaiController extends Controller
{
    private $validate_model = [
        'tenant_id' => ['required', 'integer'],
        'pengunjung_id' => ['required', 'integer'],
        'waktu' => ['required', 'string'],
        'nilai_pelayanan' => ['required', 'integer'],
        'nilai_produk' => ['required', 'integer'],
        'nilai_promisi' => ['required', 'integer'],
        'nilai_tampilan' => ['required', 'integer'],
        'nilai_saran' => ['required', 'string'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) return PengunjungTenant::datatable($request);


        $nilais = config('app.bm_tenant_nilai', []);
        $nilai_warna = config('app.bm_tenant_nilai_warna', []);
        $pertanyaans = [
            'nilai_pelayanan',
            'nilai_produk',
            'nilai_promisi',
            'nilai_tampilan',
        ];

        $page_attr = adminBreadcumb(h_prefix());

        $view = path_view('pages.admin.bm.nilai');
        $data = compact('page_attr', 'view', 'nilais', 'nilai_warna', 'pertanyaans');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new PengunjungTenant();
            $model->tenant_id = $request->tenant_id;
            $model->pengunjung_id = $request->pengunjung_id;
            $model->waktu = $request->waktu;
            $model->nilai_pelayanan = $request->nilai_pelayanan;
            $model->nilai_produk = $request->nilai_produk;
            $model->nilai_promisi = $request->nilai_promisi;
            $model->nilai_tampilan = $request->nilai_tampilan;
            $model->nilai_total = $request->nilai_pelayanan + $request->nilai_produk + $request->nilai_promisi + $request->nilai_tampilan;
            $model->nilai_saran = $request->nilai_saran;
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
            $model = PengunjungTenant::findOrFail($request->id);
            $request->validate($this->validate_model);
            $model->tenant_id = $request->tenant_id;
            $model->pengunjung_id = $request->pengunjung_id;
            $model->waktu = $request->waktu;
            $model->nilai_pelayanan = $request->nilai_pelayanan;
            $model->nilai_produk = $request->nilai_produk;
            $model->nilai_promisi = $request->nilai_promisi;
            $model->nilai_tampilan = $request->nilai_tampilan;
            $model->nilai_total = $request->nilai_pelayanan + $request->nilai_produk + $request->nilai_promisi + $request->nilai_tampilan;
            $model->nilai_saran = $request->nilai_saran;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(PengunjungTenant $model): mixed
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
                $return = $this->delete(PengunjungTenant::find($id));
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
        return PengunjungTenant::with(['pengunjung', 'tenant'])->whereId($request->id)->first();
    }

    public function tenant_select2(Request $request)
    {
        try {
            $model = Tenant::select(['id', DB::raw('nama as text')])
                ->whereRaw("`nama` like '%$request->search%'")
                ->orderBy('nama')
                ->limit(10);

            $result = $model->get()->toArray();
            if ($request->with_empty) {
                $result = array_merge([['id' => '', 'text' => 'Semua Tenant']], $result);
            }

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function pengunjung_select2(Request $request)
    {
        try {
            $model = Pengunjung::select(['id', DB::raw('nama as text')])
                ->whereRaw("`nama` like '%$request->search%'")
                ->orderBy('nama')
                ->limit(10);

            $result = $model->get()->toArray();
            if ($request->with_empty) {
                $result = array_merge([['id' => '', 'text' => 'Semua Pengunjung']], $result);
            }

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function export(Request $request)
    {
        return PengunjungTenant::export($request);
    }
}
