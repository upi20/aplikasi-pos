<?php

namespace App\Http\Controllers\Admin\BusinessMatching;

use App\Http\Controllers\Controller;
use App\Models\BusinessMatching\PengunjungTenant;
use App\Models\BusinessMatching\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class TenantController extends Controller
{
    private $validate_model = [
        'nama' => ['required', 'string'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) return Tenant::datatable($request);

        $page_attr = adminBreadcumb(h_prefix());

        $view = path_view('pages.admin.bm.tenant');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function pengunjung(Request $request, Tenant $tenant)
    {
        // if (request()->ajax()) return Tenant::datatable($request);

        $page_attr = adminBreadcumb(h_prefix(min: 2), addDashboard: true);
        $total = PengunjungTenant::whereTenantId($tenant->id)->sum('nilai_total');

        $view = path_view('pages.admin.bm.tenant_pengunjung');
        $data = compact('page_attr', 'view', 'tenant', 'total');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function pengunjung_datatable(Request $request)
    {
        return PengunjungTenant::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new Tenant();
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Tenant::image_folder), $foto);
            }

            $model->nama = $request->nama;
            // save foto
            $model->foto = $foto;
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
            $model = Tenant::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            // foto handle
            $foto = '';
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path(Tenant::image_folder), $foto);

                // delete foto
                if ($model->foto) {
                    $path = public_path(Tenant::image_folder . "/$model->foto");
                    delete_file($path);
                }
                // save foto
                $model->foto = $foto;
            }

            $model->nama = $request->nama;
            $model->save();

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Tenant $model): mixed
    {
        try {

            // delete foto
            if ($model->foto) {
                $path = public_path(Tenant::image_folder . "/$model->foto");
                delete_file($path);
            }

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
                $return = $this->delete(Tenant::find($id));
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
        $model = Tenant::findOrFail($request->id);
        $model->foto_link = $model->fotoUrl();
        return $model;
    }

    public function qr(Tenant $tenant)
    {
        $name = "$tenant->slug.png";
        $url = route('bm', $tenant->slug);
        $file = public_path(Tenant::image_folder) . "/$name";

        if (file_exists($file)) unlink($file);
        qrc_generate($url, 1000, save: true, save_path: $file);

        $full_path = $file;
        if (file_exists($full_path)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($name) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($full_path));
            readfile($full_path);
            die;
        } else return response()->json(['messange' => 'file not found'], 404);
    }

    public function export(Request $request)
    {
        return Tenant::export($request);
    }

    private function insertExport()
    {
        $tenants = [
            'Vanjava Travel',
            'temanjalanjalan_',
            'Rava tour and travel',
            'Twin Nainai Bersaudara',
            'information center',
            'Agnrlproject',
            'K Interior Design',
            'Pidot Production',
            'Sarana Multi Fotografi',
            'Aping Moto',
            '4 the shoot',
            'Dapur Micheen',
            'Karima',
            'Zona Zieun - ZaraeVizan',
            'INR Handmade',
            'PARKLIFE STUDIO',
            'Thrives.project Souvenir & Merchandise',
            'Ried Kantongku',
            'SAS DENTAL INDONESIA',
            'Ayam Goreng Merakyat',
            'Ayam bakar serambi rasa',
            'PT. Tjap Bahari Indonesia',
            'Catering aisna',
            'Lastari Homemade Food',
            'Dapoer Mamanana',
            'Doyan Cilok',
            'Ceureng',
            "Abon Ayam '89",
            'REMPEYEK KACANG SAYANG SAYANGE',
            'Selastra Coffee Shop',
            'REHAT COFFEE',
            'Brownice bitz',
            'Zeitin food dan Zaitin Craft',
            'Go-Yam Crispy',
            "Mamcemil'am",
            'STIK PISANG MUSTAFA BANANAISME',
            'Isa Cosmetics Bandung',
            'Gayeumix',
            'Tjemilan Group Jaya',
            'Tempis',
            'Sugara',
            'De Laekker',
            'Dracaena Kitchen',
            'Sasta Coffee',
            'Rindu Cheesetea',
            'MYC',
            'LENGGAK LENGGOK',
            'HKI',
            'CEREWET STORE',
            'dnd cookies',
            'CAMTAN FT BOUDICA',
            "D'KAT",
            'ENDICRAFT',
            'Cerewet craft',
            'BINGKAI',
            'BEACHYLOOK',
            'KEMENKUMHAM',
            'LPH UIN',
            'KOMPOS',
            'Mitra Citra Remaja PKBI',
            'Diecaster',
            'Group Stand 1',
            'Group Stand 2',
            'Group Stand 3',
            'Group Stand 4',
            'Group Stand 5',
            'Group Stand 6',
            'Group Stand 7',
            'Group Stand 8',
            'Group Stand 9',
            'Group Stand 10',
            'Group Stand 11',
            'Group Stand 12',
            'Group Stand 13',
            'Group Stand 14',
            'Group Stand 15',
            'Group Stand 16',
            'Group Stand 17',
            'Group Stand 18',
            'Group Stand 19',
            'Group Stand 20',
            'Group Stand 21',
            'Group Stand 22',
            'Group Stand 23',
            'Group Stand 24',
            'Group Stand 25',
            'Group Stand 26',
            'Group Stand 27',
            'Group Stand 28',
            'Group Stand 29',
            'Group Stand 30',
            'Group Stand 31',
            'Group Stand 32',
            'Group Stand 33',
            'Group Stand 34',
            'Group Stand 35',
        ];

        DB::beginTransaction();
        foreach ($tenants as $t) {
            $tenant = new Tenant();
            $tenant->nama = $t;
            $tenant->save();
        }

        DB::commit();
    }
}
