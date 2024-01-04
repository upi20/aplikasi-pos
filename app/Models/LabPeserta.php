<?php

namespace App\Models;

use App\Mail\PesertaVerifikasiEmail;
use App\Models\Address\District;
use App\Models\Address\Province;
use App\Models\Address\Regencie;
use App\Models\Address\Village;
use App\Models\Latsar\Absensi\Kegiatan;
use App\Models\Latsar\Absensi\Peserta as AbsensiPeserta;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Latsar\PesertaDaftar;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LabPeserta extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'user_id',
        'nopeserta',
        'nik',
        'nama',
        'email',
        'email_verifed_at',
        'email_verifed_token',
        'no_whatsapp',
        'tempat_lahir',
        'tanggal_lahir',
        'usia_saat_daftar',
        'jenis_kelamin',
        'agama',
        'pendidikan_terakhir',
        'ktp_provinsi_id',
        'ktp_kab_kot_id',
        'ktp_kecamatan_id',
        'ktp_des_kel_id',
        'ktp_alamat_lengkap',
        'ktp_rt',
        'ktp_rw',
        'ktp_file',
        'ktp_ada',
        'kk_file',
        'domisili', // asal
        'domisili_provinsi_id',
        'domisili_kab_kot_id',
        'domisili_kecamatan_id',
        'domisili_des_kel_id',
        'domisili_alamat_lengkap',
        'domisili_rt',
        'domisili_rw',
        'domisili_file',

        // kontak
        'instagram',
        'facebook',
        'twitter',

        // ba
        'alasan',
        'usaha',
        'kendala_usaha',
        'sekilas_usaha',
        'produk',
        'pelatihan_dispora_sebelumnya',
        'pelatihan_lainnya',
        'komunitas',
        'ig_komunitas',
        'profil_komunitas',

        // sa
        'tentang_diri',
        'plus_minus_diri',
        'prestasi_diri',
        'kegagalan',
        'impian',
        'wawasan_latsar',
        'komitmen',
        'anak_ke_berapa',
        'anak_ke_berapa_dari',
        'harapan',
        'pengertian_pengusaha',
        'satusatunya',
        'cocok_pengusaha',
        'jika_tidak_jadi_pengusaha',
        'bidang',
        'bidang_spesifik',
        'pekerjaan_saat_ini',
        'persetujuan',

        'kurasi_pernah_lulus',
        'bisa_daftar_latsar',
        'jml_daftar',
        'kurasi_angkatan',
        'kurasi_latsar',
        'blokir_catatan',
        'blokir',
        'edit_data',
        'edit_data_nik',
    ];

    protected $primaryKey = 'id';
    protected $table = 'peserta';
    const tableName = 'peserta';
    const image_folder = '/upload/peserta';
    const image_default = 'upload/peserta/default.png';
    const migration = '2023_06_08_165851_create_pesertas_table';
    const seeder = 'PesertaTableSeeder';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function ktp_provinsi()
    {
        return $this->belongsTo(Province::class, 'ktp_provinsi_id', 'id');
    }

    public function ktp_kab_kot()
    {
        return $this->belongsTo(Regencie::class, 'ktp_kab_kot_id', 'id');
    }

    public function ktp_kecamatan()
    {
        return $this->belongsTo(District::class, 'ktp_kecamatan_id', 'id');
    }

    public function ktp_des_kel()
    {
        return $this->belongsTo(Village::class, 'ktp_des_kel_id', 'id');
    }

    public function domisili_provinsi()
    {
        return $this->belongsTo(Province::class, 'domisili_provinsi_id', 'id');
    }

    public function domisili_kab_kot()
    {
        return $this->belongsTo(Regencie::class, 'domisili_kab_kot_id', 'id');
    }

    public function domisili_kecamatan()
    {
        return $this->belongsTo(District::class, 'domisili_kecamatan_id', 'id');
    }

    public function domisili_des_kel()
    {
        return $this->belongsTo(Village::class, 'domisili_des_kel_id', 'id');
    }

    public function ktpFileUrl()
    {
        $file = $this->attributes['ktp_file'];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function kkFileUrl()
    {
        $file = $this->attributes['kk_file'];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function domisiliFileUrl()
    {
        $file = $this->attributes['domisili_file'];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function produkFileUrl()
    {
        $file = $this->attributes['produk'];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function ktpAdaText()
    {
        $item = $this->attributes['ktp_ada'];
        return $item == 1 ? 'Ada' : 'Tidak Ada';
    }

    public function ktpAdaClass()
    {
        $item = $this->attributes['ktp_ada'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function persetujuanText()
    {
        $item = $this->attributes['persetujuan'];
        return $item == 1 ? 'Ya' : 'Tidak';
    }

    public function persetujuanClass()
    {
        $item = $this->attributes['persetujuan'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function kurasi_pernah_lulusText()
    {
        $item = $this->attributes['kurasi_pernah_lulus'];
        return $item == 1 ? 'Pernah' : 'Tidak';
    }

    public function kurasi_pernah_lulusClass()
    {
        $item = $this->attributes['kurasi_pernah_lulus'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function bisa_daftar_latsarText()
    {
        $item = $this->attributes['bisa_daftar_latsar'];
        return $item == 1 ? 'Ya' : 'Tidak';
    }

    public function bisa_daftar_latsarClass()
    {
        $item = $this->attributes['bisa_daftar_latsar'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function edit_dataText()
    {
        $item = $this->attributes['edit_data'];
        return $item == 1 ? 'Ya' : 'Tidak';
    }

    public function edit_dataClass()
    {
        $item = $this->attributes['edit_data'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function edit_data_nikText()
    {
        $item = $this->attributes['edit_data_nik'];
        return $item == 1 ? 'Ya' : 'Tidak';
    }

    public function edit_data_nikClass()
    {
        $item = $this->attributes['edit_data_nik'];
        return $item == 1 ? 'success' : 'danger';
    }

    public function blokirText()
    {
        $item = $this->attributes['blokir'];
        return $item == 1 ? 'Ya' : 'Tidak';
    }

    public function blokirClass()
    {
        $item = $this->attributes['blokir'];
        return $item == 1 ? 'danger' : 'success';
    }

    public function pendaftarans()
    {
        return $this->hasMany(PesertaDaftar::class, 'peserta_id', 'id');
    }

    public function latsars()
    {
        return $this->hasMany(LatsarPeserta::class, 'peserta_id', 'id');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;

        $t_prov = Province::tableName;
        $t_kab = Regencie::tableName;
        $t_kec = District::tableName;
        $t_des = Village::tableName;
        $min_usia = setting_get('latsar.pendaftaran.usia.min', 16);
        $max_usia = setting_get('latsar.pendaftaran.usia.max', 30);
        $base_url_image_folder = url(str_replace('./', '', static::image_folder)) . '/';
        $image_default = url(static::image_default);

        // cusotm query
        // ========================================================================================================
        // creted at and updated at
        $date_format_fun = function (string $select, string $format, string $alias) use ($table): array {
            $str = <<<SQL
                (DATE_FORMAT($table.$select, '$format'))
            SQL;
            return [$alias => $str, ($alias . '_alias') => $alias];
        };

        $c_created = 'created';
        $c_created_str = 'created_str';
        $c_updated = 'updated';
        $c_updated_str = 'updated_str';
        $c_tanggal_lahir_str = 'tanggal_lahir_str';
        $query = array_merge($query, $date_format_fun('created_at', '%d-%b-%Y', $c_created));
        $query = array_merge($query, $date_format_fun('created_at', '%W, %d %M %Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));
        $query = array_merge($query, $date_format_fun('tanggal_lahir', '%d-%b-%Y', $c_tanggal_lahir_str));

        // ktp_file
        $c_ktp_file_link = 'ktp_file_link';
        $query[$c_ktp_file_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.ktp_file), '$image_default')
        SQL;
        $query["{$c_ktp_file_link}_alias"] = $c_ktp_file_link;

        // kk_file
        $c_kk_file_link = 'kk_file_link';
        $query[$c_kk_file_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.kk_file), '$image_default')
        SQL;
        $query["{$c_kk_file_link}_alias"] = $c_kk_file_link;

        // domisili_file
        $c_domisili_file_link = 'domisili_file_link';
        $query[$c_domisili_file_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.domisili_file), '$image_default')
        SQL;
        $query["{$c_domisili_file_link}_alias"] = $c_domisili_file_link;

        // produk
        $c_produk_link = 'produk_link';
        $query[$c_produk_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.produk), '$image_default')
        SQL;
        $query["{$c_produk_link}_alias"] = $c_produk_link;

        // ktp_ada
        $c_ktp_ada_str = 'ktp_ada_str';
        $query[$c_ktp_ada_str] = <<<SQL
                (if($table.ktp_ada = 1, 'Ada', 'Tidak Ada'))
        SQL;
        $query["{$c_ktp_ada_str}_alias"] = $c_ktp_ada_str;

        $c_ktp_ada_class = 'ktp_ada_class';
        $query[$c_ktp_ada_class] = <<<SQL
                (if($table.ktp_ada = 1, 'text-success', 'text-danger'))
        SQL;
        $query["{$c_ktp_ada_class}_alias"] = $c_ktp_ada_class;

        // domisili
        $c_domisili_str = 'domisili_str';
        $query[$c_domisili_str] = <<<SQL
                (if($table.domisili = 1, 'Kota Bandung', 'Luar Kota Bandung'))
        SQL;
        $query["{$c_domisili_str}_alias"] = $c_domisili_str;

        $c_domisili_class = 'domisili_class';
        $query[$c_domisili_class] = <<<SQL
                (if($table.domisili = 1, 'text-success', 'text-danger'))
        SQL;
        $query["{$c_domisili_class}_alias"] = $c_domisili_class;

        // Alamat ktp ===
        // ktp_provinsi
        $c_ktp_provinsi = 'ktp_provinsi';
        $query[$c_ktp_provinsi] = "ktp_prov.name";
        $query["{$c_ktp_provinsi}_alias"] = $c_ktp_provinsi;

        // ktp_kab_kot
        $c_ktp_kab_kot = 'ktp_kab_kot';
        $query[$c_ktp_kab_kot] = "ktp_kab.name";
        $query["{$c_ktp_kab_kot}_alias"] = $c_ktp_kab_kot;

        // ktp_kecamatan
        $c_ktp_kecamatan = 'ktp_kecamatan';
        $query[$c_ktp_kecamatan] = "ktp_kec.name";
        $query["{$c_ktp_kecamatan}_alias"] = $c_ktp_kecamatan;

        // ktp_des_kel
        $c_ktp_des_kel = 'ktp_des_kel';
        $query[$c_ktp_des_kel] = "ktp_des.name";
        $query["{$c_ktp_des_kel}_alias"] = $c_ktp_des_kel;


        // Alamat domisili ===
        // domisili_provinsi
        $c_domisili_provinsi = 'domisili_provinsi';
        $query[$c_domisili_provinsi] = "domisili_prov.name";
        $query["{$c_domisili_provinsi}_alias"] = $c_domisili_provinsi;

        // domisili_kab_kot
        $c_domisili_kab_kot = 'domisili_kab_kot';
        $query[$c_domisili_kab_kot] = "domisili_kab.name";
        $query["{$c_domisili_kab_kot}_alias"] = $c_domisili_kab_kot;

        // domisili_kecamatan
        $c_domisili_kecamatan = 'domisili_kecamatan';
        $query[$c_domisili_kecamatan] = "domisili_kec.name";
        $query["{$c_domisili_kecamatan}_alias"] = $c_domisili_kecamatan;

        // domisili_des_kel
        $c_domisili_des_kel = 'domisili_des_kel';
        $query[$c_domisili_des_kel] = "domisili_des.name";
        $query["{$c_domisili_des_kel}_alias"] = $c_domisili_des_kel;


        // tanggal_lahir
        $c_tanggal_lahir_class = 'tanggal_lahir_class';
        $query[$c_tanggal_lahir_class] = <<<SQL
                (if($table.usia_saat_daftar >= $min_usia and $table.usia_saat_daftar <=$max_usia, 'text-success', 'text-danger'))
        SQL;
        $query["{$c_tanggal_lahir_class}_alias"] = $c_tanggal_lahir_class;

        // Lainnya ==============================
        // Pernah lulus kurasi
        $c_kurasi_pernah_lulus_str = 'kurasi_pernah_lulus_str';
        $query[$c_kurasi_pernah_lulus_str] = <<<SQL
                (if($table.kurasi_pernah_lulus = 1, 'Pernah', 'Belum'))
        SQL;
        $query["{$c_kurasi_pernah_lulus_str}_alias"] = $c_kurasi_pernah_lulus_str;

        $c_kurasi_pernah_lulus_class = 'kurasi_pernah_lulus_class';
        $query[$c_kurasi_pernah_lulus_class] = <<<SQL
                (if($table.kurasi_pernah_lulus = 1, 'success', 'danger'))
        SQL;
        $query["{$c_kurasi_pernah_lulus_class}_alias"] = $c_kurasi_pernah_lulus_class;

        // Blokir
        $c_blokir_str = 'blokir_str';
        $query[$c_blokir_str] = <<<SQL
                (if($table.blokir = 1, 'Ya', 'Tidak'))
        SQL;
        $query["{$c_blokir_str}_alias"] = $c_blokir_str;

        $c_blokir_class = 'blokir_class';
        $query[$c_blokir_class] = <<<SQL
                (if($table.blokir = 1, 'danger', 'success'))
        SQL;
        $query["{$c_blokir_class}_alias"] = $c_blokir_class;

        // Edit Data
        $c_edit_data_str = 'edit_data_str';
        $query[$c_edit_data_str] = <<<SQL
                (if($table.edit_data = 1, 'Ya', 'Tidak'))
        SQL;
        $query["{$c_edit_data_str}_alias"] = $c_edit_data_str;

        $c_edit_data_class = 'edit_data_class';
        $query[$c_edit_data_class] = <<<SQL
                (if($table.edit_data = 1, 'success', 'danger'))
        SQL;
        $query["{$c_edit_data_class}_alias"] = $c_edit_data_class;

        // Edit Data NIK
        $c_edit_data_nik_str = 'edit_data_nik_str';
        $query[$c_edit_data_nik_str] = <<<SQL
                (if($table.edit_data_nik = 1, 'Ya', 'Tidak'))
        SQL;
        $query["{$c_edit_data_nik_str}_alias"] = $c_edit_data_nik_str;

        $c_edit_data_nik_class = 'edit_data_nik_class';
        $query[$c_edit_data_nik_class] = <<<SQL
                (if($table.edit_data_nik = 1, 'success', 'danger'))
        SQL;
        $query["{$c_edit_data_nik_class}_alias"] = $c_edit_data_nik_class;
        // ========================================================================================================


        // ========================================================================================================
        // select raw as alias
        $sraa = function (string $col) use ($query): string {
            return $query[$col] . ' as ' . $query[$col . '_alias'];
        };
        $model_filter = [
            $c_created,
            $c_created_str,
            $c_updated,
            $c_updated_str,
            $c_ktp_file_link,
            $c_kk_file_link,
            $c_domisili_file_link,
            $c_produk_link,
            $c_ktp_ada_str,
            $c_ktp_ada_class,
            $c_domisili_str,
            $c_domisili_class,

            $c_ktp_provinsi,
            $c_ktp_kab_kot,
            $c_ktp_kecamatan,
            $c_ktp_des_kel,
            $c_domisili_provinsi,
            $c_domisili_kab_kot,
            $c_domisili_kecamatan,
            $c_domisili_des_kel,
            $c_tanggal_lahir_class,
            $c_tanggal_lahir_str,

            // lainnya
            $c_kurasi_pernah_lulus_str,
            $c_kurasi_pernah_lulus_class,
            $c_blokir_str,
            $c_blokir_class,
            $c_edit_data_str,
            $c_edit_data_class,
            $c_edit_data_nik_str,
            $c_edit_data_nik_class,
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = static::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw))
            ->leftJoin("$t_prov as ktp_prov", "$table.ktp_provinsi_id", "=", "ktp_prov.id")
            ->leftJoin("$t_kab as ktp_kab", "$table.ktp_kab_kot_id", "=", "ktp_kab.id")
            ->leftJoin("$t_kec as ktp_kec", "$table.ktp_kecamatan_id", "=", "ktp_kec.id")
            ->leftJoin("$t_des as ktp_des", "$table.ktp_des_kel_id", "=", "ktp_des.id")
            ->leftJoin("$t_prov as domisili_prov", "$table.domisili_provinsi_id", "=", "domisili_prov.id")
            ->leftJoin("$t_kab as domisili_kab", "$table.domisili_kab_kot_id", "=", "domisili_kab.id")
            ->leftJoin("$t_kec as domisili_kec", "$table.domisili_kecamatan_id", "=", "domisili_kec.id")
            ->leftJoin("$t_des as domisili_des", "$table.domisili_des_kel_id", "=", "domisili_des.id");

        // Filter =====================================================================================================
        // filter tanggal lahir
        $filter = $request->filter;
        if (isset($filter['tanggal_lahir_dari'])) {
            $model->where("$table.tanggal_lahir", '>=', $filter['tanggal_lahir_dari']);
        }

        if (isset($filter['tanggal_lahir_sampai'])) {
            $model->where("$table.tanggal_lahir", '<=', $filter['tanggal_lahir_sampai']);
        }

        // filter usia
        $filter = $request->filter;
        if (isset($filter['usia_saat_daftar_dari'])) {
            $model->where("$table.usia_saat_daftar", '>=', $filter['usia_saat_daftar_dari']);
        }

        if (isset($filter['usia_saat_daftar_sampai'])) {
            $model->where("$table.usia_saat_daftar", '<=', $filter['usia_saat_daftar_sampai']);
        }

        // filter jumlah daftar
        $filter = $request->filter;
        if (isset($filter['jml_daftar_dari'])) {
            $model->where("$table.jml_daftar", '>=', $filter['jml_daftar_dari']);
        }

        if (isset($filter['jml_daftar_sampai'])) {
            $model->where("$table.jml_daftar", '<=', $filter['jml_daftar_sampai']);
        }

        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter custom
        $filters = [
            'ktp_provinsi_id',
            'ktp_kab_kot_id',
            'ktp_kecamatan_id',
            'ktp_des_kel_id',
            'domisili',
            'domisili_provinsi_id',
            'domisili_kab_kot_id',
            'domisili_kecamatan_id',
            'domisili_des_kel_id',
            'kurasi_pernah_lulus',
            'blokir',
            'edit_data',
            'edit_data_nik',
        ];

        foreach ($filters as  $f) {
            if ($f_c($f) !== false) {
                $model->whereRaw("$table.$f='{$f_c($f)}'");
            }
        }
        // ========================================================================================================


        // ========================================================================================================
        $datatable = Datatables::of($model)->addIndexColumn();

        // search
        // ========================================================================================================
        $query_filter = $query;
        $datatable->filter(function ($query) use ($model_filter, $query_filter, $table) {
            $search = request('search');
            $search = isset($search['value']) ? $search['value'] : null;
            if ((is_null($search) || $search == '') && count($model_filter) > 0) return false;

            // tambah pencarian
            $static = new static();
            $search_add = $static->fillable;
            $search_add = array_map(function ($v) use ($table) {
                return "$table.$v";
            }, $search_add);
            $search_arr = array_merge($model_filter, $search_add);

            // pake or where
            $search_str = "(";
            foreach ($search_arr as $k => $v) {
                $or = (($k + 1) < count($search_arr)) ? 'or' : '';
                $column = isset($query_filter[$v]) ? $query_filter[$v] : $v;
                $search_str .= "$column like '%$search%' $or ";
            }

            $search_str .= ")";
            $query->whereRaw($search_str);
        });

        // create datatable
        return $datatable->make(true);
    }

    public static function emailToken(): string
    {
        $loop = true;
        $result = '';
        while ($loop) {
            $result = Str::random(40);
            $result = str_replace('$', '', $result);
            $result = str_replace('&', '', $result);
            $result = str_replace('/', '', $result);

            $cek = static::where('email_verifed_token', $result)->count();
            if ($cek <= 0) $loop = false;
        }

        return $result;
    }

    public function kirimEmailVerifikasi($deskripsi = null, $subject = null)
    {
        $token = $this->attributes['email_verifed_token'];
        $email = $this->attributes['email'];
        if (is_null($token)) {
            $this->email_verifed_token = static::emailToken();
            $this->save();
        }

        $deskripsi = is_null($deskripsi) ? "Terima kasih telah melakukan pendaftaran. Untuk bisa melakukan pendaftaran Pelatihan dasar anda diharuskan untuk verifikasi email ini dengan cara klik tombol dibawah ini." : $deskripsi;
        $subject = is_null($subject) ? 'Peserta Verifikasi Email' : $subject;

        // try {
        //     $peserta = $this;
        //     $res = dispatch(new SendEmailVerificationPesertaJob($email, $peserta, $subject, $deskripsi));
        // } catch (Exception $e) {
        //     $res = $e->getMessage();
        // }

        // return $res;
    }

    public static function getNoPeserta(Latsar $latsar)
    {
        $len = strlen($latsar->kode) + 2;
        $pan_len = 4;
        $get = static::select(DB::raw("MAX(CAST(SUBSTRING(nopeserta, $len, $pan_len) AS SIGNED INTEGER)) as max_value"))->where('nopeserta', 'like', "CBBS003%")->first();
        $number = $get->max_value == null ? 1 : ($get->max_value + 1);
        $no = str_pad($number, $pan_len, '0', STR_PAD_LEFT);

        return "C{$latsar->kode}{$no}";
    }

    public function setAllDataNull()
    {
        foreach ($this->getFillable() as $v) $this->{$v} = null;
        return $this;
    }

    // import data
    public static function import()
    {
        $file_excel = public_path('backup/Sample.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $in_bandung = 703;
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $nama = $v[4];
            $email = $v[5];
            $latsar_id = $v[2];
            $latsar = Latsar::find($latsar_id);

            // insert user
            $user = new User();
            $user->name = $nama;
            $user->email = $email;
            $user->active = 1;
            $user->password = Hash::make('12345678');
            $user->save();

            // insert role
            $user->assignRole(['Peserta']);

            // insert peserta data
            $peserta = new Peserta();
            $peserta->user_id = $user->id;

            // $peserta->nopeserta = static::getNoPeserta($latsar);

            $peserta->nik = $v[3];
            $peserta->nama = $nama;
            $peserta->email = $email;
            $peserta->no_whatsapp = $v[6];
            $peserta->tempat_lahir = $v[7];
            $peserta->tanggal_lahir = $v[8];
            $usia = $v[9];
            if (is_null($usia)) {
                $carbon = Carbon::parse($v[8]);
                $age = $carbon->diff(Carbon::now());
                $usia = $age->y;
            }
            $peserta->usia_saat_daftar = $usia;
            $peserta->jenis_kelamin = $v[10];
            $peserta->agama = $v[11];
            $peserta->pendidikan_terakhir = $v[12];

            if ($k <= $in_bandung) {
                $peserta->ktp_provinsi_id = 32;
                $peserta->ktp_kab_kot_id = 3273;
                $kecamatan = District::inRandomOrder()->where('regency_id', 3273)->first();
                $peserta->ktp_kecamatan_id = $kecamatan->id;

                $kelurahan = Village::inRandomOrder()->where('district_id', $kecamatan->id)->first();
                $peserta->ktp_des_kel_id = $kelurahan->id;

                $peserta->ktp_alamat_lengkap = $v[13];
                $peserta->ktp_rt = random_int(1, 10);
                $peserta->ktp_rw = random_int(1, 10);

                // bandung
                $peserta->domisili = 1;
            } else {
                // luar bandung
                $provinsi = Province::inRandomOrder()->where('id', '<>', 32)->first();
                $peserta->ktp_provinsi_id = $provinsi->id;

                $kab = Regencie::inRandomOrder('province_id', $provinsi->id)->first();
                $peserta->ktp_kab_kot_id = $kab->id;

                $kecamatan = District::inRandomOrder()->where('regency_id', $kab->id)->first();
                $peserta->ktp_kecamatan_id = $kecamatan->id;

                $kelurahan = Village::inRandomOrder()->where('district_id', $kecamatan->id)->first();
                $peserta->ktp_des_kel_id = $kelurahan->id;

                $peserta->ktp_alamat_lengkap = 'sesuai ktp wkwk';
                $peserta->ktp_rt = random_int(1, 10);
                $peserta->ktp_rw = random_int(1, 10);

                $peserta->domisili_provinsi_id = 32;
                $peserta->domisili_kab_kot_id = 3273;
                $kecamatan = District::inRandomOrder()->where('regency_id', 3273)->first();
                $peserta->domisili_kecamatan_id = $kecamatan->id;
                $kelurahan = Village::inRandomOrder()->where('district_id', $kecamatan->id)->first();
                $peserta->domisili_des_kel_id = $kelurahan->id;

                $peserta->domisili_alamat_lengkap = $v[13];
                $peserta->domisili_rt = random_int(1, 10);
                $peserta->domisili_rw = random_int(1, 10);
            }



            $peserta->alasan = $v[14];
            $peserta->usaha = $v[15];
            $peserta->kendala_usaha = $v[16];
            $peserta->sekilas_usaha = $v[17];
            $peserta->produk = $v[18];
            $peserta->pelatihan_dispora_sebelumnya = $v[19];
            $peserta->pelatihan_lainnya = $v[20];
            $peserta->komunitas = $v[21];
            $peserta->ig_komunitas = $v[22];
            $peserta->profil_komunitas = $v[23];
            $peserta->tentang_diri = $v[24];
            $peserta->plus_minus_diri = $v[25];
            $peserta->prestasi_diri = $v[26];
            $peserta->kegagalan = $v[27];
            $peserta->impian = $v[28];
            $peserta->wawasan_latsar = $v[29];
            $peserta->komitmen = $v[30];
            $peserta->anak_ke_berapa = $v[31];
            $peserta->anak_ke_berapa_dari = $v[32];
            $peserta->harapan = $v[33];
            $peserta->pengertian_pengusaha = $v[34];
            $peserta->satusatunya = $v[35];
            $peserta->cocok_pengusaha = $v[36];
            $peserta->jika_tidak_jadi_pengusaha = $v[37];
            $peserta->bidang = $v[38];
            $peserta->bidang_spesifik = $v[39];
            $peserta->save();

            // insert peserta daftar
            $daftar = new PesertaDaftar();
            $daftar->latsar_id = $latsar_id;
            $daftar->peserta_id = $peserta->id;
            $daftar->tanggal = now();
            $daftar->angkatan = $latsar->angkatan_sekarang;
            $daftar->save();
            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;

            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    // sinkron data
    public static function sinkron()
    {
        $all = static::all();
        DB::beginTransaction();
        foreach ($all as $k => $peserta) {
            // cek bisa edit data
            $prov = $peserta->domisili == 1 ? $peserta->ktp_provinsi_id : $peserta->domisili_provinsi_id;
            if ($prov == null) {
                $peserta->edit_data = 1;
                $peserta->bisa_daftar_latsar = 0;
            } else {
                $peserta->edit_data = 0;
                $peserta->bisa_daftar_latsar = 1;
            }

            // edit nik
            if ($peserta->nik == null) {
                $peserta->edit_data_nik = 1;
            } else {
                $peserta->edit_data_nik = 0;
            }

            // cek jumlah daftar
            $peserta->jml_daftar = $peserta->pendaftarans->count();

            // cek pernah lulus
            $latsars = $peserta->latsars;
            if ($latsars->count() > 0) {
                $latsar = $latsars[0];
                $peserta->kurasi_pernah_lulus = 1;
                $peserta->kurasi_angkatan = $latsar->angkatan;
                $peserta->kurasi_latsar = $latsar->latsar->nama;

                if ($peserta->jml_daftar == 0) {
                    $daftar = new PesertaDaftar();
                    $daftar->latsar_id = $latsar->latsar->id;
                    $daftar->peserta_id = $peserta->id;
                    $daftar->tanggal = date('Y-m-d');
                    $daftar->angkatan = $latsar->latsar->angkatan_sekarang;
                    $daftar->status = 1;
                    // $daftar->nopeserta = Peserta::getNoPeserta($latsar->latsar);
                    $daftar->save();
                    $peserta->jml_daftar = 1;
                }
            } else {
                $peserta->kurasi_pernah_lulus = 0;
            }
            $peserta->save();

            $total = $all->count();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
    }

    public static function sinkron2()
    {
        $all = static::all();
        DB::beginTransaction();
        $total = $all->count();
        foreach ($all as $k => $peserta) {
            $luar_bandung = $peserta->domisili == 0;
            if ($luar_bandung) {
                $t_prov = Province::tableName;
                $t_kab = Regencie::tableName;
                $t_kec = District::tableName;
                $t_kel = Village::tableName;

                $prov = DB::select("SELECT * FROM $t_prov WHERE id <> ?  ORDER BY RAND() limit ?", [32, 1]);
                $peserta->ktp_provinsi_id = $prov[0]->id;

                $kab = DB::select("SELECT * FROM $t_kab WHERE province_id = ? ORDER BY RAND() limit ?", [$prov[0]->id, 1]);
                $peserta->ktp_kab_kot_id = $kab[0]->id;

                $kec = DB::select("SELECT * FROM $t_kec WHERE regency_id = ? ORDER BY RAND() limit ?", [$kab[0]->id, 1]);
                $peserta->ktp_kecamatan_id = $kec[0]->id;

                $kel = DB::select("SELECT * FROM $t_kel WHERE district_id = ? ORDER BY RAND() limit ?", [$kec[0]->id, 1]);
                $peserta->ktp_des_kel_id = $kel[0]->id;

                $peserta->save();
            }

            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
    }

    public static function resetPeserta()
    {
        DB::beginTransaction();
        $array_from_excel = Peserta::all();

        foreach ($array_from_excel as $k => $peserta) {

            $peserta->kurasi_pernah_lulus = 0;
            $peserta->bisa_daftar_latsar = 1;
            $peserta->jml_daftar = 0;
            $peserta->kurasi_angkatan = null;
            $peserta->kurasi_latsar = null;
            $peserta->blokir = 0;
            $peserta->edit_data = 1;
            $peserta->edit_data_nik = 1;
            $peserta->nopeserta = null;
            $peserta->nik = null;
            $peserta->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
        DB::commit();
    }

    public static function pb2023()
    {
        $file_excel = public_path('backup/pb2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 5;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);

        // buat absen //===========================================================================
        $a_tn = new Kegiatan();
        $a_tn->angkatan = $angkatan;
        $a_tn->latsar_id = $latsar_id;
        $a_tn->key = Kegiatan::makeKey();
        $a_tn->nama = 'Talent Maping';
        $a_tn->tanggal = '2023-06-22';
        $a_tn->save();

        $a_p1 = new Kegiatan();
        $a_p1->angkatan = $angkatan;
        $a_p1->latsar_id = $latsar_id;
        $a_p1->key = Kegiatan::makeKey();
        $a_p1->nama = 'Pelatihan Hari 1';
        $a_p1->tanggal = '2023-06-26';
        $a_p1->save();

        $a_p2 = new Kegiatan();
        $a_p2->angkatan = $angkatan;
        $a_p2->latsar_id = $latsar_id;
        $a_p2->key = Kegiatan::makeKey();
        $a_p2->nama = 'Pelatihan Hari 2';
        $a_p2->tanggal = '2023-06-27';
        $a_p2->save();

        $a_pn1 = new Kegiatan();
        $a_pn1->angkatan = $angkatan;
        $a_pn1->latsar_id = $latsar_id;
        $a_pn1->key = Kegiatan::makeKey();
        $a_pn1->nama = 'Pendampingan Managerial Skills';
        $a_pn1->tanggal = '2023-07-04';
        $a_pn1->save();

        $a_pn2 = new Kegiatan();
        $a_pn2->angkatan = $angkatan;
        $a_pn2->latsar_id = $latsar_id;
        $a_pn2->key = Kegiatan::makeKey();
        $a_pn2->nama = 'Pendampingan Praktek';
        $a_pn2->tanggal = '2023-07-05';
        $a_pn2->save();

        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $nama = $v[1];
            $email = $v[2];
            $no_whatsapp = $v[3];

            // buat user //========================================================================
            $user = new User();
            $user->name = $nama;
            $user->email = $email;
            $user->active = 1;
            $user->password = Hash::make('12345678');
            $user->save();

            // insert role //======================================================================
            $user->assignRole(['Peserta']);

            // insert peserta data //==============================================================
            $peserta = new Peserta();
            $peserta->user_id = $user->id;
            // $peserta->nopeserta = static::getNoPeserta($latsar);
            $peserta->nama = $nama;
            $peserta->email = $email;
            $peserta->no_whatsapp = $no_whatsapp;

            // detail lain
            $peserta->email_verifed_at = now();
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 0;
            $peserta->jml_daftar = 1;
            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->blokir = 0;
            $peserta->edit_data = 1;
            $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $daftar = new PesertaDaftar();
            $daftar->latsar_id = $latsar_id;
            $daftar->peserta_id = $peserta->id;
            $daftar->tanggal = "2023-05-01";
            $daftar->angkatan = $angkatan;
            $daftar->status = 1;
            $daftar->save();

            // insert peserta lolos //=============================================================
            $daftar_lolos = new LatsarPeserta();
            $daftar_lolos->latsar_id = $latsar_id;
            $daftar_lolos->peserta_id = $peserta->id;
            $daftar_lolos->angkatan = $angkatan;
            $daftar_lolos->save();

            // Insert Absensi // ==================================================================
            if ($v[4]) {
                // talent mapping
                $absen_a_tn = new AbsensiPeserta();
                $absen_a_tn->latsar_id = $latsar_id;
                $absen_a_tn->peserta_id = $peserta->id;
                $absen_a_tn->kegiatan_id = $a_tn->id;
                $absen_a_tn->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_tn->angkatan = $angkatan;
                $absen_a_tn->no = $k - 2;
                $absen_a_tn->waktu = "07:00:00";
                $absen_a_tn->nilai = 90;
                $absen_a_tn->save();
            }

            if ($v[5]) {
                // pelatihan hari 1
                $absen_a_p1 = new AbsensiPeserta();
                $absen_a_p1->latsar_id = $latsar_id;
                $absen_a_p1->peserta_id = $peserta->id;
                $absen_a_p1->kegiatan_id = $a_p1->id;
                $absen_a_p1->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_p1->angkatan = $angkatan;
                $absen_a_p1->no = $k - 2;
                $absen_a_p1->waktu = "07:00:00";
                $absen_a_p1->nilai = 90;
                $absen_a_p1->save();
            }

            if ($v[6]) {
                // pelatihan hari 2
                $absen_a_p2 = new AbsensiPeserta();
                $absen_a_p2->latsar_id = $latsar_id;
                $absen_a_p2->peserta_id = $peserta->id;
                $absen_a_p2->kegiatan_id = $a_p2->id;
                $absen_a_p2->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_p2->angkatan = $angkatan;
                $absen_a_p2->no = $k - 2;
                $absen_a_p2->waktu = "07:00:00";
                $absen_a_p2->nilai = 90;
                $absen_a_p2->save();
            }

            if ($v[7]) {
                // pendampingan hari 1
                $absen_a_pn1 = new AbsensiPeserta();
                $absen_a_pn1->latsar_id = $latsar_id;
                $absen_a_pn1->peserta_id = $peserta->id;
                $absen_a_pn1->kegiatan_id = $a_pn1->id;
                $absen_a_pn1->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_pn1->angkatan = $angkatan;
                $absen_a_pn1->no = $k - 2;
                $absen_a_pn1->waktu = "07:00:00";
                $absen_a_pn1->nilai = 90;
                $absen_a_pn1->save();
            }

            if ($v[8]) {
                // pendampingan hari 2
                $absen_a_pn2 = new AbsensiPeserta();
                $absen_a_pn2->latsar_id = $latsar_id;
                $absen_a_pn2->peserta_id = $peserta->id;
                $absen_a_pn2->kegiatan_id = $a_pn2->id;
                $absen_a_pn2->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_pn2->angkatan = $angkatan;
                $absen_a_pn2->no = $k - 2;
                $absen_a_pn2->waktu = "07:00:00";
                $absen_a_pn2->nilai = 90;
                $absen_a_pn2->save();
            }


            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function fotograpi2023()
    {
        $file_excel = public_path('backup/fotograpi2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 3;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $nama = $v[1];
            $email = $v[2];
            $no_whatsapp = $v[3];

            // buat user //========================================================================
            $user = new User();
            $user->name = $nama;
            $user->email = $email;
            $user->active = 1;
            $user->password = Hash::make('12345678');
            $user->save();

            // insert role //======================================================================
            $user->assignRole(['Peserta']);

            // insert peserta data //==============================================================
            $peserta = new Peserta();
            $peserta->user_id = $user->id;
            // $peserta->nopeserta = static::getNoPeserta($latsar);
            $peserta->nama = $nama;
            $peserta->email = $email;
            $peserta->no_whatsapp = $no_whatsapp;

            // detail lain
            $peserta->email_verifed_at = now();
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 1;
            $peserta->jml_daftar = 1;
            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->blokir = 0;
            $peserta->edit_data = 1;
            $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $daftar = new PesertaDaftar();
            $daftar->latsar_id = $latsar_id;
            $daftar->peserta_id = $peserta->id;
            $daftar->tanggal = "2023-07-10";
            $daftar->angkatan = $angkatan;
            $daftar->status = 1;
            $daftar->save();

            // insert peserta lolos //=============================================================
            $daftar_lolos = new LatsarPeserta();
            $daftar_lolos->latsar_id = $latsar_id;
            $daftar_lolos->peserta_id = $peserta->id;
            $daftar_lolos->angkatan = $angkatan;
            $daftar_lolos->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function fotograpiNew2023()
    {
        $file_excel = public_path('backup/Fotograpi 2023-07-14.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 3;
        $angkatan = 2023;
        $bdg_id = 3273;
        $jabar_id = 32;
        $latsar = Latsar::find($latsar_id);
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $email = $v[3];
            $nama = $v[1];
            $no_whatsapp = $v[2];

            // cek apakah sudah ada atau belum
            $peserta = static::where('email', $email)->first();

            // jika user tidak ada maka buat
            if ($peserta == null) {

                // buat user //========================================================================
                $user = new User();
                $user->name = $nama;
                $user->email = $email;
                $user->active = 1;
                $user->password = Hash::make('12345678');
                $user->save();

                // insert role //======================================================================
                $user->assignRole(['Peserta']);

                // insert peserta data //==============================================================
                $peserta = new Peserta();
                $peserta->user_id = $user->id;
                // $peserta->nopeserta = static::getNoPeserta($latsar);
                $peserta->nama = $nama;
                $peserta->email = $email;
                $peserta->no_whatsapp = $no_whatsapp;

                // detail lain
                $peserta->email_verifed_at = now();
                $peserta->kurasi_pernah_lulus = 1;
                $peserta->bisa_daftar_latsar = 1;
                $peserta->jml_daftar = 1;
                $peserta->kurasi_angkatan = $angkatan;
                $peserta->kurasi_latsar = $latsar->nama;
                $peserta->blokir = 0;
                $peserta->edit_data = 1;
                $peserta->edit_data_nik = 1;
                $peserta->save();

                // insert peserta daftar //============================================================
                $daftar = new PesertaDaftar();
                $daftar->latsar_id = $latsar_id;
                $daftar->peserta_id = $peserta->id;
                $daftar->tanggal = "2023-07-10";
                $daftar->angkatan = $angkatan;
                $daftar->status = 1;
                $daftar->save();
            }



            $peserta->tempat_lahir = $v[4];
            $peserta->tanggal_lahir = $v[5];
            $carbon = Carbon::parse($v[5]);
            $age = $carbon->diff(Carbon::now());
            $usia = $age->y;

            $peserta->usia_saat_daftar = $usia;
            $peserta->jenis_kelamin = $v[6];
            $peserta->agama = $v[7];
            $peserta->pendidikan_terakhir = $v[8];

            // alamat
            $peserta->ktp_alamat_lengkap = $v[9];
            $peserta->domisili_alamat_lengkap = $v[13];

            $regencie_id = $v[10];

            // jika di bandung
            if ($regencie_id == $bdg_id) {
                $peserta->ktp_kab_kot_id = $regencie_id;
                $peserta->ktp_provinsi_id = $jabar_id;
                $peserta->domisili = 1;
            } else {
                $get_db = Regencie::find($regencie_id);
                if ($get_db != null) {
                    $peserta->ktp_kab_kot_id = $get_db->id;
                    $peserta->ktp_provinsi_id = $get_db->province_id;
                }
                $peserta->domisili = 0;
            }


            // ba
            $peserta->alasan = $v[15];
            $peserta->usaha = $v[16];
            $peserta->kendala_usaha = $v[17];
            $peserta->sekilas_usaha = $v[18];
            $peserta->produk = $v[19];
            $peserta->pelatihan_dispora_sebelumnya = $v[20];
            $peserta->pelatihan_lainnya = $v[21];
            $peserta->komunitas = $v[22];
            $peserta->ig_komunitas = $v[23];
            $peserta->profil_komunitas = $v[24];
            $peserta->tentang_diri = $v[25];
            $peserta->plus_minus_diri = $v[26];
            $peserta->prestasi_diri = $v[27];
            $peserta->kegagalan = $v[28];
            $peserta->impian = $v[29];
            $peserta->wawasan_latsar = $v[30];
            $peserta->komitmen = $v[31];

            // sa
            $peserta->harapan = $v[34];
            $peserta->pengertian_pengusaha = $v[35];
            $peserta->satusatunya = $v[36];
            $peserta->cocok_pengusaha = $v[37];
            $peserta->jika_tidak_jadi_pengusaha = $v[38];
            $peserta->bidang = $v[39];
            $peserta->bidang_spesifik = $v[40];

            // kontak
            $peserta->instagram = $v[14];
            $peserta->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function kk2023()
    {
        $file_excel = public_path('backup/kk2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 7;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $nama = $v[1];
            $email = $v[2];
            $no_whatsapp = $v[3];

            // buat user //========================================================================
            $user = new User();
            $user->name = $nama;
            $user->email = $email;
            $user->active = 1;
            $user->password = Hash::make('12345678');
            $user->save();

            // insert role //======================================================================
            $user->assignRole(['Peserta']);

            // insert peserta data //==============================================================
            $peserta = new Peserta();
            $peserta->user_id = $user->id;
            $peserta->nopeserta = static::getNoPeserta($latsar);
            $peserta->nama = $nama;
            $peserta->email = $email;
            $peserta->no_whatsapp = $no_whatsapp;

            // detail lain
            $peserta->email_verifed_at = now();
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 1;
            $peserta->jml_daftar = 1;
            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->blokir = 0;
            $peserta->edit_data = 1;
            $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $daftar = new PesertaDaftar();
            $daftar->latsar_id = $latsar_id;
            $daftar->peserta_id = $peserta->id;
            $daftar->tanggal = "2023-07-20";
            $daftar->angkatan = $angkatan;
            $daftar->status = 1;
            $daftar->save();

            // insert peserta lolos //=============================================================
            $daftar_lolos = new LatsarPeserta();
            $daftar_lolos->latsar_id = $latsar_id;
            $daftar_lolos->peserta_id = $peserta->id;
            $daftar_lolos->angkatan = $angkatan;
            $daftar_lolos->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function fixNoPeserta()
    {
        $daftar = PesertaDaftar::with(['latsar', 'peserta'])->get();
        $total = $daftar->count();

        DB::beginTransaction();
        foreach ($daftar as $k => $d) {
            $d->{'nopeserta'} = static::getNoPeserta($d->latsar);
            $peserta = $d->peserta;
            $peserta->nopeserta = $d->{'nopeserta'};

            $d->save();
            $peserta->save();

            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
    }

    public static function pesertaRole()
    {
        $pesertas = static::with(['user'])->get();
        $total = $pesertas->count();
        DB::beginTransaction();
        foreach ($pesertas as $k => $peserta) {
            $user = $peserta->user;
            $user->assignRole(['Peserta']);
            $user->save();

            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function fixLolosKurasi()
    {
        $pesertas = PesertaDaftar::all();
        $total = $pesertas->count();
        DB::beginTransaction();
        foreach ($pesertas as $k => $peserta) {

            $cek = LatsarPeserta::where('peserta_id', $peserta->peserta_id)->where('latsar_id', $peserta->latsar_id)->count();
            if ($cek != 0) continue;
            $peserta->status = 2;
            $peserta->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function importFull2()
    {
        $file_excel = public_path('backup/Latsar-2023-07-12.xlsx');
        $angkatan = 2023;
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();

        $gets = Latsar::all();
        $latsars = [];
        foreach ($gets as $get) $latsars[$get->id] = $get;

        DB::beginTransaction();
        foreach ($array_from_excel as $k => $v) {
            if ($k < 3 || $v[2] == null) continue;

            $tanggal = $v[0];
            $latsar = $latsars[$v[1]];
            $nama = $v[2];
            $email = $v[4];
            $no_whatsapp = $v[3];

            $user = User::where('email', $email)->first();
            if (is_null($user)) {
                // buat user //========================================================================
                $user = new User();
                $user->name = $nama;
                $user->email = $email;
                $user->active = 1;
                $user->password = Hash::make('12345678');
                $user->save();

                // insert role //======================================================================
                $user->assignRole(['Peserta']);
            }

            // insert peserta data //==============================================================
            $peserta = Peserta::where('email', $email)->first();
            if (is_null($peserta)) {
                $peserta = new Peserta();
            }

            // inti
            if (is_null($peserta->user_id)) $peserta->user_id = $user->id;
            if (is_null($peserta->nama)) $peserta->nama = $nama;
            if (is_null($peserta->email)) $peserta->email = $email;
            if (is_null($peserta->no_whatsapp)) $peserta->no_whatsapp = $no_whatsapp;

            // biodata
            if (is_null($peserta->tempat_lahir)) $peserta->tempat_lahir = $v[5];
            if (is_null($peserta->tanggal_lahir)) $peserta->tanggal_lahir = $v[6];
            if (is_null($peserta->usia_saat_daftar)) {
                $carbon = Carbon::parse($peserta->tanggal_lahir);
                $age = $carbon->diff($tanggal);
                $usia = $age->y;
                $peserta->usia_saat_daftar = $usia;
            }
            if (is_null($peserta->jenis_kelamin)) $peserta->jenis_kelamin = $v[7];
            if (is_null($peserta->agama)) $peserta->agama = $v[8];
            if (is_null($peserta->pendidikan_terakhir)) $peserta->pendidikan_terakhir = $v[9];
            if (is_null($peserta->ktp_alamat_lengkap)) $peserta->ktp_alamat_lengkap = $v[10];
            if (is_null($peserta->domisili_alamat_lengkap)) $peserta->domisili_alamat_lengkap = $v[14];
            if (is_null($peserta->domisili)) {
                $peserta->domisili = ($peserta->domisili_alamat_lengkap == null) ? 1 : 0;
            }

            // kontak
            if (is_null($peserta->instagram)) $peserta->instagram = $v[16];

            // self assesment
            if (is_null($peserta->alasan)) $peserta->alasan = $v[18];
            if (is_null($peserta->usaha)) $peserta->usaha = $v[19];
            if (is_null($peserta->kendala_usaha)) $peserta->kendala_usaha = $v[20];
            if (is_null($peserta->sekilas_usaha)) $peserta->sekilas_usaha = $v[21];
            if (is_null($peserta->produk)) $peserta->produk = $v[22];
            if (is_null($peserta->pelatihan_dispora_sebelumnya)) $peserta->pelatihan_dispora_sebelumnya = $v[23];
            if (is_null($peserta->pelatihan_lainnya)) $peserta->pelatihan_lainnya = $v[24];
            if (is_null($peserta->komunitas)) $peserta->komunitas = $v[25];
            if (is_null($peserta->ig_komunitas)) $peserta->ig_komunitas = $v[26];
            if (is_null($peserta->profil_komunitas)) $peserta->profil_komunitas = $v[27];

            // bussines asessment
            if (is_null($peserta->tentang_diri)) $peserta->tentang_diri = $v[28];
            if (is_null($peserta->plus_minus_diri)) $peserta->plus_minus_diri = $v[29];
            if (is_null($peserta->prestasi_diri)) $peserta->prestasi_diri = $v[30];
            if (is_null($peserta->kegagalan)) $peserta->kegagalan = $v[31];
            if (is_null($peserta->impian)) $peserta->impian = $v[32];
            if (is_null($peserta->wawasan_latsar)) $peserta->wawasan_latsar = $v[33];
            if (is_null($peserta->komitmen)) $peserta->komitmen = $v[34];
            if (is_null($peserta->harapan)) $peserta->harapan = $v[36];
            if (is_null($peserta->pengertian_pengusaha)) $peserta->pengertian_pengusaha = $v[37];
            if (is_null($peserta->satusatunya)) $peserta->satusatunya = $v[38];
            if (is_null($peserta->cocok_pengusaha)) $peserta->cocok_pengusaha = $v[39];
            if (is_null($peserta->jika_tidak_jadi_pengusaha)) $peserta->jika_tidak_jadi_pengusaha = $v[40];
            if (is_null($peserta->bidang)) $peserta->bidang = $v[41];
            if (is_null($peserta->bidang_spesifik)) $peserta->bidang_spesifik = $v[42];
            if (is_null($peserta->persetujuan)) $peserta->persetujuan = 1;

            // detail lain
            if (is_null($peserta->email_verifed_at)) $peserta->email_verifed_at = "$tanggal 00:00:00";
            if (is_null($peserta->kurasi_pernah_lulus)) $peserta->kurasi_pernah_lulus = 0;
            if (is_null($peserta->bisa_daftar_latsar)) $peserta->bisa_daftar_latsar = 1;
            if (is_null($peserta->kurasi_angkatan)) $peserta->kurasi_angkatan = $angkatan;
            if (is_null($peserta->kurasi_latsar)) $peserta->kurasi_latsar = $latsar->nama;
            if (is_null($peserta->blokir)) $peserta->blokir = 0;
            if (is_null($peserta->edit_data)) $peserta->edit_data = 1;
            if (is_null($peserta->edit_data_nik)) $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $cek = PesertaDaftar::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->count();

            if ($cek < 1) {
                $daftar = new PesertaDaftar();
                $daftar->latsar_id = $latsar->id;
                $daftar->peserta_id = $peserta->id;
                $daftar->tanggal = $tanggal;
                $daftar->angkatan = $angkatan;
                $daftar->status = 2; // ditolak
                $daftar->nopeserta = static::getNoPeserta($latsar);
                $daftar->save();

                // tambah jumlah daftar peserta
                $peserta->jml_daftar = is_null($peserta->jml_daftar) ? 0 : ($peserta->jml_daftar + 1);
                if (is_null($peserta->nopeserta)) $peserta->nopeserta = $daftar->nopeserta;
                $peserta->save();
            }

            // counter
            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }



        DB::commit();
        return true;
    }

    public static function lab()
    {
        $pesertas = static::with(['user'])->get();
        $total = count($pesertas);

        foreach ($pesertas as $k => $peserta) {
            // $cek = LatsarPeserta::where('peserta_id', $peserta->id)->count();
            // if ($cek < 1) {
            //     $peserta->kurasi_angkatan = null;
            //     $peserta->kurasi_latsar = null;
            //     $peserta->kurasi_pernah_lulus = 0;
            //     $peserta->save();
            // }

            // $peserta->user->assignRole(['Peserta']);

            // $cek = PesertaDaftar::where('peserta_id', $peserta->id)->count();
            // if ($cek > 0) {
            //     $peserta->bisa_daftar_latsar = 1;
            //     $peserta->save();
            // }
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
    }

    public static function sinkronv3()
    {
        // sinkron jumlah daftar dan lolos kurasi
        $pesertas = static::all();

        foreach ($pesertas as $peserta) {
            $cek = LatsarPeserta::with(['latsar'])->where('peserta_id', $peserta->id)->first();
            if ($cek == null) {
                $peserta->kurasi_angkatan = null;
                $peserta->kurasi_latsar = null;
                $peserta->kurasi_pernah_lulus = 0;
                $peserta->bisa_daftar_latsar = 1;
            } else {
                $peserta->kurasi_angkatan = $cek->angkatan;
                $peserta->kurasi_latsar = $cek->latsar->nama;
                $peserta->kurasi_pernah_lulus = 1;
                $peserta->bisa_daftar_latsar = 0;
            }

            $peserta->jml_daftar = PesertaDaftar::where('peserta_id', $peserta->id)->count();
            $peserta->save();
        }
    }

    public static function kk2023v2()
    {
        $file_excel = public_path('backup/kk2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 7;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $email = $v[2];

            $peserta = static::where('email', $email)->first();
            $daftar = PesertaDaftar::where('peserta_id', $peserta->id)
                ->where('latsar_id', $latsar_id)
                ->where('angkatan', $angkatan)->first();
            $daftar->status = 1;
            $daftar->save();

            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 0;
            $peserta->nopeserta = $daftar->nopeserta;
            $peserta->save();

            $latPeserta = new LatsarPeserta();
            $latPeserta->latsar_id = $latsar_id;
            $latPeserta->peserta_id = $peserta->id;
            $latPeserta->angkatan = $angkatan;
            $latPeserta->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function brt2023()
    {
        $file_excel = public_path('backup/brt2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 4;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $email = $v[2];

            $peserta = static::where('email', $email)->first();
            $daftar = PesertaDaftar::where('peserta_id', $peserta->id)
                ->where('latsar_id', $latsar_id)
                ->where('angkatan', $angkatan)->first();
            $daftar->status = 1;
            $daftar->save();

            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 0;
            $peserta->nopeserta = $daftar->nopeserta;
            $peserta->save();

            $latPeserta = new LatsarPeserta();
            $latPeserta->latsar_id = $latsar_id;
            $latPeserta->peserta_id = $peserta->id;
            $latPeserta->angkatan = $angkatan;
            $latPeserta->save();

            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function pb2023v2()
    {
        $file_excel = public_path('backup/pb2023.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        DB::beginTransaction();
        $latsar_id = 5;
        $angkatan = 2023;
        $latsar = Latsar::find($latsar_id);

        // buat absen //===========================================================================
        $a_tn = new Kegiatan();
        $a_tn->angkatan = $angkatan;
        $a_tn->latsar_id = $latsar_id;
        $a_tn->key = Kegiatan::makeKey();
        $a_tn->nama = 'Talent Maping';
        $a_tn->tanggal = '2023-06-22';
        $a_tn->save();

        $a_p1 = new Kegiatan();
        $a_p1->angkatan = $angkatan;
        $a_p1->latsar_id = $latsar_id;
        $a_p1->key = Kegiatan::makeKey();
        $a_p1->nama = 'Pelatihan Hari 1';
        $a_p1->tanggal = '2023-06-26';
        $a_p1->save();

        $a_p2 = new Kegiatan();
        $a_p2->angkatan = $angkatan;
        $a_p2->latsar_id = $latsar_id;
        $a_p2->key = Kegiatan::makeKey();
        $a_p2->nama = 'Pelatihan Hari 2';
        $a_p2->tanggal = '2023-06-27';
        $a_p2->save();

        $a_pn1 = new Kegiatan();
        $a_pn1->angkatan = $angkatan;
        $a_pn1->latsar_id = $latsar_id;
        $a_pn1->key = Kegiatan::makeKey();
        $a_pn1->nama = 'Pendampingan Managerial Skills';
        $a_pn1->tanggal = '2023-07-04';
        $a_pn1->save();

        $a_pn2 = new Kegiatan();
        $a_pn2->angkatan = $angkatan;
        $a_pn2->latsar_id = $latsar_id;
        $a_pn2->key = Kegiatan::makeKey();
        $a_pn2->nama = 'Pendampingan Praktek';
        $a_pn2->tanggal = '2023-07-05';
        $a_pn2->save();

        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $email = $v[2];

            // peserta data //====================================================================
            $peserta = Peserta::where('email', $email)->first();

            // insert peserta lolos //=============================================================
            $daftar_lolos = new LatsarPeserta();
            $daftar_lolos->latsar_id = $latsar_id;
            $daftar_lolos->peserta_id = $peserta->id;
            $daftar_lolos->angkatan = $angkatan;
            $daftar_lolos->save();

            $daftar = PesertaDaftar::where('peserta_id', $peserta->id)->where('latsar_id', $latsar_id)->first();
            $daftar->status = 1;
            $daftar->status_catatan = null;
            $daftar->save();

            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 0;
            $peserta->nopeserta = $daftar->nopeserta;
            $peserta->save();

            // Insert Absensi // ==================================================================
            if ($v[4]) {
                // talent mapping
                $absen_a_tn = new AbsensiPeserta();
                $absen_a_tn->latsar_id = $latsar_id;
                $absen_a_tn->peserta_id = $peserta->id;
                $absen_a_tn->kegiatan_id = $a_tn->id;
                $absen_a_tn->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_tn->angkatan = $angkatan;
                $absen_a_tn->no = $k - 2;
                $absen_a_tn->waktu = "08:00:00";
                $absen_a_tn->nilai = 90;
                $absen_a_tn->save();
            }

            if ($v[5]) {
                // pelatihan hari 1
                $absen_a_p1 = new AbsensiPeserta();
                $absen_a_p1->latsar_id = $latsar_id;
                $absen_a_p1->peserta_id = $peserta->id;
                $absen_a_p1->kegiatan_id = $a_p1->id;
                $absen_a_p1->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_p1->angkatan = $angkatan;
                $absen_a_p1->no = $k - 2;
                $absen_a_p1->waktu = "08:00:00";
                $absen_a_p1->nilai = 90;
                $absen_a_p1->save();
            }

            if ($v[6]) {
                // pelatihan hari 2
                $absen_a_p2 = new AbsensiPeserta();
                $absen_a_p2->latsar_id = $latsar_id;
                $absen_a_p2->peserta_id = $peserta->id;
                $absen_a_p2->kegiatan_id = $a_p2->id;
                $absen_a_p2->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_p2->angkatan = $angkatan;
                $absen_a_p2->no = $k - 2;
                $absen_a_p2->waktu = "08:00:00";
                $absen_a_p2->nilai = 90;
                $absen_a_p2->save();
            }

            if ($v[7]) {
                // pendampingan hari 1
                $absen_a_pn1 = new AbsensiPeserta();
                $absen_a_pn1->latsar_id = $latsar_id;
                $absen_a_pn1->peserta_id = $peserta->id;
                $absen_a_pn1->kegiatan_id = $a_pn1->id;
                $absen_a_pn1->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_pn1->angkatan = $angkatan;
                $absen_a_pn1->no = $k - 2;
                $absen_a_pn1->waktu = "08:00:00";
                $absen_a_pn1->nilai = 90;
                $absen_a_pn1->save();
            }

            if ($v[8]) {
                // pendampingan hari 2
                $absen_a_pn2 = new AbsensiPeserta();
                $absen_a_pn2->latsar_id = $latsar_id;
                $absen_a_pn2->peserta_id = $peserta->id;
                $absen_a_pn2->kegiatan_id = $a_pn2->id;
                $absen_a_pn2->peserta_latsar_id = $daftar_lolos->id;
                $absen_a_pn2->angkatan = $angkatan;
                $absen_a_pn2->no = $k - 2;
                $absen_a_pn2->waktu = "08:00:00";
                $absen_a_pn2->nilai = 90;
                $absen_a_pn2->save();
            }


            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();

        return true;
    }

    public static function nameUcfirst()
    {
        $pesertas = static::with(['user'])->get();
        $total = count($pesertas);

        DB::beginTransaction();
        foreach ($pesertas as $k => $peserta) {
            $newNama = filterNama($peserta->nama);
            $newEmail = strtolower($peserta->email);
            $peserta->{'nama'} = $newNama;
            $peserta->{'email'} = $newEmail;
            $peserta->save();

            $peserta->user->{'name'} = $newNama;
            $peserta->user->{'email'} = $newEmail;
            $peserta->user->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen % {$newNama}" . PHP_EOL;
        }

        DB::commit();

        return true;
    }


    public static function importLolos()
    {
        $file_excel = public_path('backup/import_lolos.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();
        $total = count($array_from_excel);

        $gets = Latsar::all();
        $latsars = [];
        foreach ($gets as $get) $latsars[$get->id] = $get;

        DB::beginTransaction();
        foreach ($array_from_excel as $k => $v) {
            if ($k < 2) continue;
            $angkatan = $v[1];
            $latsar_id = $v[2];
            $latsar = $latsars[$latsar_id];
            $nama = filterNama($v[3]);
            $email = strtolower($v[4]);

            $user = User::where('email', $email)->first();
            if (is_null($user)) {
                // buat user //========================================================================
                $user = new User();
                $user->name = $nama;
                $user->email = $email;
                $user->active = 1;
                $user->password = Hash::make('12345678');
                $user->save();

                // insert role //======================================================================
                $user->assignRole(['Peserta']);
            }

            // insert peserta data //==============================================================
            $peserta = Peserta::where('email', $email)->first();
            // peserta ada berdasarkan email
            if (is_null($peserta)) {
                // jika peserta tidak ada maka buat peserta
                $peserta = new Peserta();
                $peserta->nama = $nama;
                $peserta->email = $email;
                $peserta->user_id = $user->id;
                $peserta->save();
            }

            // insert peserta daftar //============================================================
            $daftar = PesertaDaftar::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->first();
            if ($daftar == null) {
                $daftar = new PesertaDaftar();
                $daftar->latsar_id = $latsar->id;
                $daftar->peserta_id = $peserta->id;
                $daftar->angkatan = $angkatan;
                $daftar->nopeserta = static::getNoPeserta($latsar);
                $daftar->save();

                // tambah jumlah daftar peserta
                $peserta->jml_daftar = is_null($peserta->jml_daftar) ? 0 : ($peserta->jml_daftar + 1);
            }
            $peserta->jml_daftar = (int)$peserta->jml_daftar === 0 ? 1 : $peserta->jml_daftar;
            $daftar->status = 1; // diterima
            $daftar->save();

            $peserta->kurasi_angkatan = $angkatan;
            $peserta->kurasi_latsar = $latsar->nama;
            $peserta->kurasi_pernah_lulus = 1;
            $peserta->bisa_daftar_latsar = 1;
            $peserta->nopeserta = $daftar->nopeserta;
            $peserta->save();

            // insert peserta lulus kurasi //=======================================================
            $latPeserta = LatsarPeserta::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->where('angkatan', $angkatan)->first();

            if ($latPeserta == null) {
                $latPeserta = new LatsarPeserta();
                $latPeserta->latsar_id = $latsar_id;
                $latPeserta->peserta_id = $peserta->id;
                $latPeserta->angkatan = $angkatan;
                $latPeserta->save();
            }

            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
        return true;
    }

    public static function importFull()
    {
        $file_excel = public_path('backup/Latsar-2023-07-29.xlsx');
        $angkatan = 2023;
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();

        $gets = Latsar::all();
        $latsars = [];
        foreach ($gets as $get) $latsars[$get->id] = $get;

        DB::beginTransaction();
        foreach ($array_from_excel as $k => $v) {
            if ($k < 3 || $v[2] == null) continue;

            $tanggal = $v[0];
            $latsar = $latsars[$v[1]];
            $nama = $v[2];
            $email = $v[4];
            $no_whatsapp = $v[3];

            $user = User::where('email', $email)->first();
            if (is_null($user)) {
                // buat user //========================================================================
                $user = new User();
                $user->name = $nama;
                $user->email = $email;
                $user->active = 1;
                $user->password = Hash::make('12345678');
                $user->save();

                // insert role //======================================================================
                $user->assignRole(['Peserta']);
            }

            // insert peserta data //==============================================================
            $peserta = Peserta::where('email', $email)->first();
            if (is_null($peserta)) {
                $peserta = new Peserta();
            }

            // inti
            if (is_null($peserta->user_id)) $peserta->user_id = $user->id;
            if (is_null($peserta->nama)) $peserta->nama = $nama;
            if (is_null($peserta->email)) $peserta->email = $email;
            if (is_null($peserta->no_whatsapp)) $peserta->no_whatsapp = $no_whatsapp;

            // biodata
            if (is_null($peserta->tempat_lahir)) $peserta->tempat_lahir = $v[5];
            if (is_null($peserta->tanggal_lahir)) $peserta->tanggal_lahir = $v[6];
            if (is_null($peserta->usia_saat_daftar)) {
                $carbon = Carbon::parse($peserta->tanggal_lahir);
                $age = $carbon->diff($tanggal);
                $usia = $age->y;
                $peserta->usia_saat_daftar = $usia;
            }
            if (is_null($peserta->jenis_kelamin)) $peserta->jenis_kelamin = $v[7];
            if (is_null($peserta->agama)) $peserta->agama = $v[8];
            if (is_null($peserta->pendidikan_terakhir)) $peserta->pendidikan_terakhir = $v[9];
            if (is_null($peserta->ktp_alamat_lengkap)) $peserta->ktp_alamat_lengkap = $v[10];
            if (is_null($peserta->domisili_alamat_lengkap)) $peserta->domisili_alamat_lengkap = $v[14];
            if (is_null($peserta->domisili)) {
                $peserta->domisili = ($peserta->domisili_alamat_lengkap == null) ? 1 : 0;
            }

            // kontak
            if (is_null($peserta->instagram)) $peserta->instagram = $v[16];

            // self assesment
            if (is_null($peserta->alasan)) $peserta->alasan = $v[18];
            if (is_null($peserta->usaha)) $peserta->usaha = $v[19];
            if (is_null($peserta->kendala_usaha)) $peserta->kendala_usaha = $v[20];
            if (is_null($peserta->sekilas_usaha)) $peserta->sekilas_usaha = $v[21];
            if (is_null($peserta->produk)) $peserta->produk = $v[22];
            if (is_null($peserta->pelatihan_dispora_sebelumnya)) $peserta->pelatihan_dispora_sebelumnya = $v[23];
            if (is_null($peserta->pelatihan_lainnya)) $peserta->pelatihan_lainnya = $v[24];
            if (is_null($peserta->komunitas)) $peserta->komunitas = $v[25];
            if (is_null($peserta->ig_komunitas)) $peserta->ig_komunitas = $v[26];
            if (is_null($peserta->profil_komunitas)) $peserta->profil_komunitas = $v[27];

            // bussines asessment
            if (is_null($peserta->tentang_diri)) $peserta->tentang_diri = $v[28];
            if (is_null($peserta->plus_minus_diri)) $peserta->plus_minus_diri = $v[29];
            if (is_null($peserta->prestasi_diri)) $peserta->prestasi_diri = $v[30];
            if (is_null($peserta->kegagalan)) $peserta->kegagalan = $v[31];
            if (is_null($peserta->impian)) $peserta->impian = $v[32];
            if (is_null($peserta->wawasan_latsar)) $peserta->wawasan_latsar = $v[33];
            if (is_null($peserta->komitmen)) $peserta->komitmen = $v[34];
            if (is_null($peserta->harapan)) $peserta->harapan = $v[36];
            if (is_null($peserta->pengertian_pengusaha)) $peserta->pengertian_pengusaha = $v[37];
            if (is_null($peserta->satusatunya)) $peserta->satusatunya = $v[38];
            if (is_null($peserta->cocok_pengusaha)) $peserta->cocok_pengusaha = $v[39];
            if (is_null($peserta->jika_tidak_jadi_pengusaha)) $peserta->jika_tidak_jadi_pengusaha = $v[40];
            if (is_null($peserta->bidang)) $peserta->bidang = $v[41];
            if (is_null($peserta->bidang_spesifik)) $peserta->bidang_spesifik = $v[42];
            if (is_null($peserta->persetujuan)) $peserta->persetujuan = 1;

            // detail lain
            if (is_null($peserta->email_verifed_at)) $peserta->email_verifed_at = "$tanggal 00:00:00";
            if (is_null($peserta->kurasi_pernah_lulus)) $peserta->kurasi_pernah_lulus = 0;
            if (is_null($peserta->bisa_daftar_latsar)) $peserta->bisa_daftar_latsar = 1;
            if (is_null($peserta->kurasi_angkatan)) $peserta->kurasi_angkatan = $angkatan;
            if (is_null($peserta->kurasi_latsar)) $peserta->kurasi_latsar = $latsar->nama;
            if (is_null($peserta->blokir)) $peserta->blokir = 0;
            if (is_null($peserta->edit_data)) $peserta->edit_data = 1;
            if (is_null($peserta->edit_data_nik)) $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $cek = PesertaDaftar::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->count();

            if ($cek < 1) {
                $daftar = new PesertaDaftar();
                $daftar->latsar_id = $latsar->id;
                $daftar->peserta_id = $peserta->id;
                $daftar->tanggal = $tanggal;
                $daftar->angkatan = $angkatan;
                $daftar->status = 2; // ditolak
                $daftar->nopeserta = static::getNoPeserta($latsar);
                $daftar->save();

                // tambah jumlah daftar peserta
                $peserta->jml_daftar = is_null($peserta->jml_daftar) ? 0 : ($peserta->jml_daftar + 1);
                if (is_null($peserta->nopeserta)) $peserta->nopeserta = $daftar->nopeserta;
                $peserta->save();
            }

            // counter
            $total = count($array_from_excel);
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
        return true;
    }

    public static function sinkronv2()
    {
        // sinkron jumlah daftar dan lolos kurasi
        $pesertas = static::all();
        $total = count($pesertas);

        foreach ($pesertas as $k => $peserta) {
            $cek = LatsarPeserta::with(['latsar'])->where('peserta_id', $peserta->id)->first();
            if ($cek == null) {
                $peserta->kurasi_angkatan = null;
                $peserta->kurasi_latsar = null;
                $peserta->kurasi_pernah_lulus = 0;
                $peserta->bisa_daftar_latsar = 1;
            } else {
                $peserta->kurasi_angkatan = $cek->angkatan;
                $peserta->kurasi_latsar = $cek->latsar->nama;
                $peserta->kurasi_pernah_lulus = 1;
                $peserta->bisa_daftar_latsar = 0;
            }

            $peserta->jml_daftar = PesertaDaftar::where('peserta_id', $peserta->id)->count();
            $peserta->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
    }

    public static function sinkronTugasKhusus()
    {
        // $gets = PesertaSubmit::with(['tugasPeserta.peserta', 'tugasPeserta.tugas'])->get();
        $gets = [];
        $total = count($gets);

        DB::beginTransaction();
        foreach ($gets as $k => $submit) {
            $kode = $submit->tugasPeserta->tugas->kode;
            $peserta = $submit->tugasPeserta->peserta;

            // cek jenis
            if ($kode == 'nib') {
                $peserta->nib = $submit->nilai_khusus;
                $peserta->save();
            } else if ($kode == 'compro') {
                $peserta->compro = $submit->lampiran;
                $peserta->save();
            }
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        DB::commit();
    }
}
