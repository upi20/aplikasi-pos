<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Address\Province;
use App\Models\Address\Regencie;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use App\Models\Latsar\Tugas\PesertaSubmit;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;
use Carbon\Carbon;
use ZerosDev\NikReader\Reader;
use Illuminate\Support\Facades\Hash;

class PesertaController extends Controller
{
    private $image_folder = Peserta::image_folder;
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Peserta::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());

        $provinces = Province::orderBy('name')->get();
        $view = path_view('pages.admin.peserta.peserta');
        $data = compact('page_attr', 'view', 'provinces');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function tambah(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 1), title: "Tambah", isChild: true);
        $page_attr['navigation'] = h_prefix(min: 1);
        $peserta = new Peserta();
        $peserta->setAllDataNull();

        $agamas = config('app.peserta.agamas');
        $pendidikans = config('app.peserta.pendidikans');
        $bidangs = config('app.peserta.bidangs');
        $bidang_spesifik = config('app.peserta.bidang_spesifik');
        $provinsis = Province::orderBy('name')->get();
        $provinsi_id = 32;
        $kab_kot_id = 3273;
        $kota_bandung = Regencie::where('id', $kab_kot_id)->first();
        $view = path_view('pages.admin.peserta.tambah');
        $isTambah = true;
        $kodes = [];
        $data = compact(
            'page_attr',
            'view',
            'peserta',
            'agamas',
            'pendidikans',
            'bidangs',
            'bidang_spesifik',
            'provinsis',
            'provinsi_id',
            'kab_kot_id',
            'kota_bandung',
            'isTambah',
            'kodes',
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function ubah(Request $request, Peserta $peserta)
    {
        $agamas = config('app.peserta.agamas');
        $pendidikans = config('app.peserta.pendidikans');
        $bidangs = config('app.peserta.bidangs');
        $bidang_spesifik = config('app.peserta.bidang_spesifik');

        $page_attr = adminBreadcumb(h_prefix(min: 2), title: "Ubah", isChild: true);
        $page_attr['navigation'] = h_prefix(min: 2);
        $provinsis = Province::orderBy('name')->get();
        $provinsi_id = 32;
        $kab_kot_id = 3273;
        $kota_bandung = Regencie::where('id', $kab_kot_id)->first();
        $view = path_view('pages.admin.peserta.tambah');
        $isTambah = false;
        $kodes = $peserta->pendaftarans()->orderBy('tanggal')->get();

        $data = compact(
            'page_attr',
            'view',
            'peserta',
            'agamas',
            'pendidikans',
            'bidangs',
            'bidang_spesifik',
            'provinsis',
            'provinsi_id',
            'kab_kot_id',
            'kota_bandung',
            'isTambah',
            'kodes',
        );
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function save(Request $request)
    {
        DB::beginTransaction();
        $provinsi_id = 32;
        $kab_kot_id = 3273;
        $email = $request->email;
        if ($email == null) return response()->json(['message' => 'Email harus di isi'], 401);

        if (is_null($request->id)) {
            $peserta = new Peserta();
        } else {
            $peserta = Peserta::findOrFail($request->id);
        }

        // cek email
        $cek_email = User::where('email', $email);
        if ($request->id != null) $cek_email->whereNot('id', $peserta->user_id);
        if ($cek_email->count() > 0) return response()->json(['message' => 'Email sudah digunakan'], 401);
        $peserta->email = $email;

        // data diri
        $peserta->nopeserta = $request->nopeserta;
        $peserta->nik = $request->nik;
        $peserta->nama = filterNama($request->nama);
        $peserta->tempat_lahir = filterNama($request->tempat_lahir);
        $peserta->tanggal_lahir = $request->tanggal_lahir;
        $peserta->usia_saat_daftar = $request->usia_saat_daftar;

        // set usia
        $peserta->jenis_kelamin = $request->jenis_kelamin;
        $peserta->agama = $request->agama;
        $peserta->pendidikan_terakhir = $request->pendidikan_terakhir;
        $peserta->ktp_ada = $request->ktp_ada;

        // validasi ktp
        if ($request->ktp_ada == 1) {
            if ($image = $request->file('ktp_file')) {
                $foto = '';
                $foto = "KTP-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($peserta->ktp_file) {
                    $path = public_path("$this->image_folder/$peserta->ktp_file");
                    delete_file($path);
                }
                // save foto
                $peserta->ktp_file = $foto;
            }
        } else {
            if ($image = $request->file('kk_file')) {
                $foto = '';
                $foto = "KK-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($peserta->kk_file) {
                    $path = public_path("$this->image_folder/$peserta->kk_file");
                    delete_file($path);
                }
                // save foto
                $peserta->kk_file = $foto;
            }
        }

        $peserta->ktp_provinsi_id = $request->ktp_provinsi_id;
        $peserta->ktp_kab_kot_id = $request->ktp_kab_kot_id;
        $peserta->ktp_kecamatan_id = $request->ktp_kecamatan_id;
        $peserta->ktp_des_kel_id = $request->ktp_des_kel_id;
        $peserta->ktp_alamat_lengkap = $request->ktp_alamat_lengkap;
        $peserta->ktp_rt = $request->ktp_rt;
        $peserta->ktp_rw = $request->ktp_rw;

        $peserta->domisili = $request->domisili;
        // alamat
        if ($request->domisili == '0') {
            $peserta->domisili_provinsi_id = $request->domisili_provinsi_id;
            $peserta->domisili_kab_kot_id = $request->domisili_kab_kot_id;
            $peserta->domisili_kecamatan_id = $request->domisili_kecamatan_id;
            $peserta->domisili_des_kel_id = $request->domisili_des_kel_id;
            $peserta->domisili_alamat_lengkap = $request->domisili_alamat_lengkap;
            $peserta->domisili_rt = $request->domisili_rt;
            $peserta->domisili_rw = $request->domisili_rw;

            // validasi alamat
            // jika ktp nya di luar bandung maka domisili nya harus di bandung kota
            if ($peserta->domisili_kab_kot_id != $kab_kot_id) {
                return response()->json(['message' => 'Domisili harus di kota bandung. Silahkan periksa Alamat Yang anda input. Terima kasih'], 401);
            }
            if ($peserta->ktp_kab_kot_id == $kab_kot_id) {
                return response()->json(['message' => 'Jika Alamat ktp anda di kota bandung, tidak perlu menggunakan surat domisili.'], 401);
            }

            if ($image = $request->file('domisili_file')) {
                $foto = '';
                $foto = "Domisili-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);

                // delete foto
                if ($peserta->domisili_file) {
                    $path = public_path("$this->image_folder/$peserta->domisili_file");
                    delete_file($path);
                }
                // save foto
                $peserta->domisili_file = $foto;
            }
        } else {
            if ($peserta->ktp_kab_kot_id != $kab_kot_id) {
                return response()->json(['message' => 'Anda harus menggunakan surat domisili. Jika menginput data KTP dengan alamat kabupaten/kota di luar Kota bandung. Silahkan periksa Alamat Yang anda input. Terima kasih'], 401);
            }
        }

        // Business Assesment
        $peserta->alasan = $request->alasan;
        $peserta->usaha = $request->usaha;
        $peserta->kendala_usaha = $request->kendala_usaha;
        $peserta->sekilas_usaha = $request->sekilas_usaha;
        if ($image = $request->file('produk')) {
            $foto = '';
            $foto = "Produk-" . create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($this->image_folder), $foto);

            // delete foto
            if ($peserta->produk) {
                $path = public_path("$this->image_folder/$peserta->produk");
                delete_file($path);
            }
            // save foto
            $peserta->produk = $foto;
        }
        $peserta->pelatihan_dispora_sebelumnya = $request->pelatihan_dispora_sebelumnya;
        $peserta->pelatihan_lainnya = $request->pelatihan_lainnya;
        $peserta->komunitas = $request->komunitas;
        $peserta->ig_komunitas = $request->ig_komunitas;
        $peserta->profil_komunitas = $request->profil_komunitas;

        // Self Assesment
        $peserta->tentang_diri = $request->tentang_diri;
        $peserta->plus_minus_diri = $request->plus_minus_diri;
        $peserta->prestasi_diri = $request->prestasi_diri;
        $peserta->kegagalan = $request->kegagalan;
        $peserta->impian = $request->impian;
        $peserta->wawasan_latsar = $request->wawasan_latsar;
        $peserta->komitmen = $request->komitmen;
        $peserta->anak_ke_berapa = $request->anak_ke_berapa;
        $peserta->anak_ke_berapa_dari = $request->anak_ke_berapa_dari;
        $peserta->harapan = $request->harapan;
        $peserta->pengertian_pengusaha = $request->pengertian_pengusaha;
        $peserta->satusatunya = $request->satusatunya;
        $peserta->cocok_pengusaha = $request->cocok_pengusaha;
        $peserta->jika_tidak_jadi_pengusaha = $request->jika_tidak_jadi_pengusaha;
        $peserta->bidang = implode(', ', $request->bidang ?? []);
        $peserta->bidang_spesifik = implode(', ', $request->bidang_spesifik ?? []);;
        $peserta->pekerjaan_saat_ini = $request->pekerjaan_saat_ini;

        // kontak
        $peserta->no_whatsapp = $request->no_whatsapp;
        $peserta->instagram = $request->instagram;
        $peserta->facebook = $request->facebook;
        $peserta->twitter = $request->twitter;
        $peserta->nib = $request->nib;
        $file = null;
        if ($image = $request->file('compro')) {
            $file_folder = PesertaSubmit::file_folder;
            $file =  create_slug($peserta->nama) . date('-YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($file_folder), $file);
            $peserta->compro = $file;
        }

        $peserta->persetujuan = 1;
        $peserta->edit_data = 0;
        $peserta->bisa_daftar_latsar = 1;
        $peserta->tahapan_daftar = $request->tahapan_daftar;

        // jika tahapan nya update biodata maka dia bisa mengedit data
        if ($request->tahapan_daftar == 2) $peserta->edit_data = 1;

        // peserta pernah lulus
        $peserta->kurasi_pernah_lulus = $request->kurasi_pernah_lulus;
        if ($request->kurasi_pernah_lulus == 1) {
            $peserta->kurasi_latsar = $request->kurasi_latsar;
            $peserta->kurasi_angkatan = $request->kurasi_angkatan;
        } else {
            $peserta->kurasi_latsar = null;
            $peserta->kurasi_angkatan = null;
        }
        $peserta->save();

        // ubah nama user
        if (is_null($peserta->user)) {
            // buat user //========================================================================
            $user = new User();
            $user->name = $peserta->nama;
            $user->email = $peserta->email;
            $user->active = 1;
            $user->password = Hash::make('12345678');
            $user->save();

            // insert role //======================================================================
            $user->assignRole(['Peserta']);

            $peserta->user_id = $user->id;
            $peserta->save();
        } else {
            $peserta->user->name = $peserta->nama;
            $peserta->user->email = $peserta->email;
            $peserta->user->save();
        }

        DB::commit();
        return response()->json();
    }

    public function delete(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                // cek apakah peserta sudah ada pendaftaran
                $peserta_daftar = PesertaDaftar::where('peserta_id', $peserta->id)->count();
                if ($peserta_daftar > 0) {
                    return response()->json(['message' => 'Data tidak bisa dihapus, karena data peserta sudah digunakan dalam data pendaftaran pelatsar.'], 400);
                }

                // cek apakah peserta sudah lulus
                $peserta_latsar = LatsarPeserta::where('peserta_id', $peserta->id)->count();
                if ($peserta_latsar > 0) {
                    return response()->json(['message' => 'Data tidak bisa dihapus, karena data peserta sudah digunakan dalam data pelatsar.'], 400);
                }

                // delete peserta
                $user_id = $peserta->user_id;
                $peserta->delete();

                // delete permissions
                $user = User::find($user_id);
                if ($user) {
                    // delete user
                    // $user->roles()->delete();
                    $user->delete();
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

    public function blokir(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->blokir_catatan = $request->catatan;
                $peserta->blokir = 1;
                $peserta->save();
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

    public function blokir_batal(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->blokir = 0;
                $peserta->save();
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

    public function hak_edit_berikan(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->edit_data = 1;
                $peserta->save();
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

    public function hak_edit_tarik(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->edit_data = 0;
                $peserta->save();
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

    public function hak_edit_nik_berikan(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->edit_data_nik = 1;
                $peserta->save();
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

    public function hak_edit_nik_tarik(Request $request)
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $peserta = Peserta::find($id);
                // cek peserta
                if ($peserta == null) {
                    return response()->json(['message' => 'Data yang dikirim tidak valid.'], 400);
                }

                $peserta->edit_data_nik = 0;
                $peserta->save();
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

    public static function export(Request $request)
    {
        return Peserta::export($request);
    }
}
