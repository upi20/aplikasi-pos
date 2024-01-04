<?php

namespace App\Models;

use App\Jobs\SendEmailVerificationPesertaJob;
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
use App\Models\Latsar\Tugas\PesertaSubmit;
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


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class Peserta extends Model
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
        'tahapan_daftar',

        'kurasi_pernah_lulus',
        'bisa_daftar_latsar',
        'jml_daftar',
        'kurasi_angkatan',
        'kurasi_latsar',
        'blokir_catatan',
        'blokir',
        'edit_data',
        'edit_data_nik',
        'compro',
        'nib',
        'progres_bisnis',
        'cv',
    ];

    protected $primaryKey = 'id';
    protected $table = 'peserta';
    const tableName = 'peserta';
    const image_folder = '/upload/peserta';
    const file_folder = '/upload/peserta/file';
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

    public function comproUrl()
    {
        $file = $this->attributes['compro'];
        return url(PesertaSubmit::file_folder . '/' . ($file ?? ''));
    }

    public function cvUrl()
    {
        $file = $this->attributes['cv'];
        return url(PesertaSubmit::file_folder . '/' . ($file ?? ''));
    }

    public function ktpFileUrl()
    {
        $file = $this->attributes['ktp_file'];
        return $file ? loader_peserta($file) : asset(static::image_default);
    }

    public function kkFileUrl()
    {
        $file = $this->attributes['kk_file'];
        return $file ? loader_peserta($file) : asset(static::image_default);
    }

    public function domisiliFileUrl()
    {
        $file = $this->attributes['domisili_file'];
        return $file ? loader_peserta($file) : asset(static::image_default);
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
        DB::statement("SET lc_time_names = 'id_ID'");
        $query = [];
        // list table
        $table = static::tableName;

        $t_prov = Province::tableName;
        $t_kab = Regencie::tableName;
        $t_kec = District::tableName;
        $t_des = Village::tableName;
        $t_user = User::tableName;
        $user_image_folder = url(User::image_folder) . '/';
        $user_image_private_folder = loader_peserta('') . '/';
        $user_image_default = url(User::image_default);

        $min_usia = setting_get('latsar.pendaftaran.usia.min', 16);
        $max_usia = setting_get('latsar.pendaftaran.usia.max', 30);
        $base_url_image_folder = url(str_replace('./', '', static::image_folder)) . '/';
        $base_url_submit_folder = url(str_replace('./', '', PesertaSubmit::file_folder)) . '/';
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
        $query = array_merge($query, $date_format_fun('created_at', '%d-%M-%Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));
        $query = array_merge($query, $date_format_fun('tanggal_lahir', '%d-%b-%Y', $c_tanggal_lahir_str));

        $c_compro_link = 'compro_link';
        $query[$c_compro_link] = <<<SQL
                concat('$base_url_submit_folder',$table.compro)
        SQL;
        $query["{$c_compro_link}_alias"] = $c_compro_link;

        $c_cv_link = 'cv_link';
        $query[$c_cv_link] = <<<SQL
                concat('$base_url_submit_folder',$table.cv)
        SQL;
        $query["{$c_cv_link}_alias"] = $c_cv_link;

        $c_foto_profile_link = 'foto_profile_link';
        $query[$c_foto_profile_link] = <<<SQL
                ifnull(concat('$user_image_folder',$t_user.foto), '$user_image_default')
        SQL;
        $query["{$c_foto_profile_link}_alias"] = $c_foto_profile_link;

        // ktp_file
        $c_ktp_file_link = 'ktp_file_link';
        $query[$c_ktp_file_link] = <<<SQL
                ifnull(concat('$user_image_private_folder',$table.ktp_file), '$image_default')
        SQL;
        $query["{$c_ktp_file_link}_alias"] = $c_ktp_file_link;

        // kk_file
        $c_kk_file_link = 'kk_file_link';
        $query[$c_kk_file_link] = <<<SQL
                ifnull(concat('$user_image_private_folder',$table.kk_file), '$image_default')
        SQL;
        $query["{$c_kk_file_link}_alias"] = $c_kk_file_link;

        // domisili_file
        $c_domisili_file_link = 'domisili_file_link';
        $query[$c_domisili_file_link] = <<<SQL
                ifnull(concat('$user_image_private_folder',$table.domisili_file), '$image_default')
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
                (if($table.domisili = 1, 'text-success', if($table.domisili_file is null, 'text-danger', 'text-warning')))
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
            $c_foto_profile_link,

            // tugas
            $c_compro_link,
            $c_cv_link,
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
            ->leftJoin("$t_des as domisili_des", "$table.domisili_des_kel_id", "=", "domisili_des.id")
            ->leftJoin($t_user, "$table.user_id", "=", "$t_user.id");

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

        if (isset($filter['ada_nib'])) {
            if ($filter['ada_nib'] == 1) {
                $model->whereNotNull("$table.nib");
            } else {
                $model->whereNull("$table.nib");
            }
        }

        if (isset($filter['ada_compro'])) {
            if ($filter['ada_compro'] == 1) {
                $model->whereNotNull("$table.compro");
            } else {
                $model->whereNull("$table.compro");
            }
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
            'jenis_kelamin',
            'agama',
            'pendidikan_terakhir',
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

        try {
            $peserta = $this;
            $res = dispatch(new SendEmailVerificationPesertaJob($email, $peserta, $subject, $deskripsi));
        } catch (Exception $e) {
            $res = $e->getMessage();
        }

        return $res;
    }

    public static function getNoPeserta(Latsar|string $latsar)
    {
        if ($latsar instanceof Latsar) {
            $kode = $latsar->kode;
        } else {
            $kode = $latsar;
        }

        $len = strlen($kode) + 2;
        $pan_len = 4;
        $get = PesertaDaftar::select(DB::raw("MAX(CAST(SUBSTRING(nopeserta, $len, $pan_len) AS SIGNED INTEGER)) as max_value"))->where('nopeserta', 'like', "%$kode%")->first();
        $number = $get->max_value == null ? 1 : ($get->max_value + 1);
        $no = str_pad($number, $pan_len, '0', STR_PAD_LEFT);
        return "C{$kode}{$no}";
    }

    public function setAllDataNull()
    {
        foreach ($this->getFillable() as $v) $this->{$v} = null;
        return $this;
    }

    public static function export(Request $request)
    {
        $excelColumn = function (int $no = 1) {
            if ($no <= 1) return 'A';
            if ($no <= 26) return chr(64 + $no);

            $pre = (int)floor($no / 26);
            if (($no % 26) == 0) {
                return chr(64 + ($pre - 1)) . 'Z';
            } else {
                return chr(64 + $pre) . chr(64 + ($no % 26));
            }
        };

        $datatable = static::datatable($request);
        $details = $datatable->getData()->data;

        // data body
        // $details = [];
        $bulan_array = [
            1 => 'Januari',
            2 => 'February',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $today_m = (int)Date("m");
        $today_d = (int)Date("d");
        $today_y = (int)Date("Y");

        $date = $today_d . " " . $bulan_array[$today_m] . " " . $today_y;

        // poin-poin header disini
        $headers = [
            'No',
            __('peserta.item.nik'),
            __('peserta.item.nama'),
            __('peserta.item.email'),
            __('peserta.item.no_whatsapp'),
            __('peserta.item.tempat_lahir'),
            __('peserta.item.tanggal_lahir'),
            __('peserta.item.usia_saat_daftar'),
            __('peserta.item.jenis_kelamin'),
            __('peserta.item.agama'),
            __('peserta.item.pendidikan_terakhir'),
            __('peserta.item.ktp_provinsi_id'),
            __('peserta.item.ktp_kab_kot_id'),
            __('peserta.item.ktp_kecamatan_id'),
            __('peserta.item.ktp_des_kel_id'),
            __('peserta.item.ktp_alamat_lengkap'),
            __('peserta.item.ktp_rt'),
            __('peserta.item.ktp_rw'),
            __('peserta.item.ktp_file'),
            __('peserta.item.ktp_ada'),
            __('peserta.item.kk_file'),
            __('peserta.item.domisili'),
            __('peserta.item.domisili_provinsi_id'),
            __('peserta.item.domisili_kab_kot_id'),
            __('peserta.item.domisili_kecamatan_id'),
            __('peserta.item.domisili_des_kel_id'),
            __('peserta.item.domisili_alamat_lengkap'),
            __('peserta.item.domisili_rt'),
            __('peserta.item.domisili_rw'),
            __('peserta.item.domisili_file'),
            __('peserta.item.instagram'),
            __('peserta.item.facebook'),
            __('peserta.item.twitter'),
            __('peserta.item.alasan'),
            __('peserta.item.usaha'),
            __('peserta.item.kendala_usaha'),
            __('peserta.item.sekilas_usaha'),
            __('peserta.item.produk'),
            __('peserta.item.pelatihan_dispora_sebelumnya'),
            __('peserta.item.pelatihan_lainnya'),
            __('peserta.item.komunitas'),
            __('peserta.item.ig_komunitas'),
            __('peserta.item.profil_komunitas'),
            __('peserta.item.tentang_diri'),
            __('peserta.item.plus_minus_diri'),
            __('peserta.item.prestasi_diri'),
            __('peserta.item.kegagalan'),
            __('peserta.item.impian'),
            __('peserta.item.wawasan_latsar'),
            __('peserta.item.komitmen'),
            __('peserta.item.anak_ke_berapa'),
            __('peserta.item.anak_ke_berapa_dari'),
            __('peserta.item.harapan'),
            __('peserta.item.pengertian_pengusaha'),
            __('peserta.item.satusatunya'),
            __('peserta.item.cocok_pengusaha'),
            __('peserta.item.jika_tidak_jadi_pengusaha'),
            __('peserta.item.bidang'),
            __('peserta.item.bidang_spesifik'),
            __('peserta.item.pekerjaan_saat_ini'),
            __('peserta.item.persetujuan'),
            __('peserta.item.kurasi_pernah_lulus'),
            __('peserta.item.bisa_daftar_latsar'),
            __('peserta.item.jml_daftar'),
            __('peserta.item.kurasi_angkatan'),
            __('peserta.item.kurasi_latsar'),
            __('peserta.item.blokir'),
            // __('peserta.item.edit_data'),
            // __('peserta.item.edit_data_nik'),
            "NIB",
            "Compro",
        ];

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = $excelColumn(count($headers));

        $title_excel = "Export Data Master Cempor Dispora Kota Bandung";
        // Header excel ================================================================================================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Dokumen Properti
        $spreadsheet->getProperties()
            ->setCreator("Administrator")
            ->setLastModifiedBy("Administrator")
            ->setTitle($title_excel)
            ->setSubject("Administrator")
            ->setDescription($title_excel)
            ->setKeywords("Laporan, Report")
            ->setCategory("Laporan, Report");

        // set default font
        $spreadsheet->getDefaultStyle()->getFont()->setName('Calibri');
        $spreadsheet->getDefaultStyle()->getFont()->setSize(11);

        // header 2 ====================================================================================================
        $row += 1;
        $sheet->mergeCells($col_start . $row . ":" . $col_end . $row)->setCellValue("A$row", $title_excel);
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray([
            "font" => [
                "bold" => true,
                "size" => 13
            ],
            "alignment" => [
                "horizontal" => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Tabel =======================================================================================================
        // Tabel Header
        $row += 2;
        $styleArray = [
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '93C5FD',
                ]
            ],
        ];
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->getAlignment()->setWrapText(true);
        $row++;
        $styleArray['fill']['startColor']['rgb'] = 'E5E7EB';
        $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);

        // apply header
        for ($i = 0; $i < count($headers); $i++) {
            $sheet->setCellValue($excelColumn($i + 1) . ($row - 1), $headers[$i]);
            $sheet->setCellValue($excelColumn($i + 1) . $row, ($i + 1));
        }

        // tabel body
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'],
                ],
            ],
            "alignment" => [
                'wrapText' => TRUE,
                'vertical' => Alignment::VERTICAL_TOP
            ]
        ];
        $start_tabel = $row + 1;
        foreach ($details as $detail) {
            $c = 1;
            $row++;

            $sheet->setCellValue($excelColumn($c) . "$row", $row - 5);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nik);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nama);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->email);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->no_whatsapp);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tempat_lahir);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tanggal_lahir);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->usia_saat_daftar);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jenis_kelamin);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->agama);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pendidikan_terakhir);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_provinsi);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_kab_kot);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_kecamatan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_des_kel);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_alamat_lengkap);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_rt);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_rw);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_file_link);
            $sheet->setCellValue($excelColumn(++$c) . "$row", ($detail->ktp_ada ? 'Ya' : 'Tidak'));
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kk_file_link);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_str);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_provinsi);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_kab_kot);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_kecamatan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_des_kel);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_alamat_lengkap);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_rt);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_rw);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_file_link);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->instagram);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->facebook);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->twitter);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->alasan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->usaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kendala_usaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->sekilas_usaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->produk);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pelatihan_dispora_sebelumnya);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pelatihan_lainnya);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->komunitas);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ig_komunitas);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->profil_komunitas);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tentang_diri);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->plus_minus_diri);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->prestasi_diri);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kegagalan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->impian);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->wawasan_latsar);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->komitmen);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->anak_ke_berapa);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->anak_ke_berapa_dari);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->harapan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pengertian_pengusaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->satusatunya);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->cocok_pengusaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jika_tidak_jadi_pengusaha);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bidang);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bidang_spesifik);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pekerjaan_saat_ini);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->persetujuan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_pernah_lulus_str);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bisa_daftar_latsar);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jml_daftar);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_angkatan);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_latsar);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->blokir);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data_nik);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data_nik);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nib);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->compro_link);

            if ($detail->blokir) {
                $spreadsheet->getActiveSheet()->getStyle($col_start . $row . ":" .  $col_end . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
            }
        }

        // format
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_start . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // border all data
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_end . $row)->applyFromArray($styleArray);


        // function for width column
        function w($width)
        {
            return 0.71 + $width;
        }

        // set width column
        // for ($i = 65; $i < (65 + count($headers)); $i++) {
        $spreadsheet->getActiveSheet()->getColumnDimension("A")->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension("B")->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension("C")->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension("D")->setAutoSize(true);
        $spreadsheet->getActiveSheet()->getColumnDimension("E")->setAutoSize(true);
        // }

        // set  printing area
        $spreadsheet->getActiveSheet()->getPageSetup()->setPrintArea($col_start . '1:' . $col_end . $row);
        $spreadsheet->getActiveSheet()->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_PORTRAIT);
        $spreadsheet->getActiveSheet()->getPageSetup()
            ->setPaperSize(PageSetup::PAPERSIZE_A4);

        // margin
        $spreadsheet->getActiveSheet()->getPageMargins()->setTop(1);
        $spreadsheet->getActiveSheet()->getPageMargins()->setRight(0);
        $spreadsheet->getActiveSheet()->getPageMargins()->setLeft(0);
        $spreadsheet->getActiveSheet()->getPageMargins()->setBottom(0);

        // page center on
        $spreadsheet->getActiveSheet()->getPageSetup()->setHorizontalCentered(true);
        $spreadsheet->getActiveSheet()->getPageSetup()->setVerticalCentered(false);

        // simpan excel ke directory
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $date = date('Y-m-d-H-i-s');
        $rand = rand(1, 100);
        $file_name = "$date-$rand-$title_excel.xlsx";
        $path = public_path(ExportDataHistory::file_folder) . "/$file_name";
        $writer->save($path);

        // simpan ke database
        $save = new ExportDataHistory();
        $save->user_id = auth()->user()->id;
        $save->waktu = now();
        $save->keterangan = $request->keterangan;
        $save->file = $file_name;
        $save->modul = "Master Data";
        $save->save();

        return redirect($save->fileUrl());
    }

    public static function syncDaftarLatsar()
    {
        // sinkron jumlah daftar dan lolos kurasi
        $pesertas = static::all();

        DB::beginTransaction();
        $total = $pesertas->count();
        foreach ($pesertas as  $k => $peserta) {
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
                $peserta->bisa_daftar_latsar = 1;
            }

            $peserta->jml_daftar = PesertaDaftar::where('peserta_id', $peserta->id)->count();
            $peserta->save();

            $presen = ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
        DB::commit();
    }

    // backup database angkatan 2 full akun saja tanpa kurasi
    // INSERT INTO `latsar` (`id`, `kode`, `nama`, `foto`, `slug`, `angkatan_sekarang`, `dibuka`, `deskripsi`, `created_at`, `updated_at`) VALUES (NULL, 'CRR002', 'Craft Resin', '20231003215418.webp', 'craft-resin', '2022', '0', '', '2023-10-03 21:54:18', '2023-10-03 21:54:18'), (NULL, 'CPW002', 'Copywriting', '20231003215632.png', 'copywriting', '2022', '0', '', '2023-10-03 21:56:32', '2023-10-03 21:56:32') (NULL, 'RJT002', 'Rajut', '20231003215448.jpg', 'rajut', '2022', '0', '', '2023-10-03 21:56:32', '2023-10-03 21:56:32')
    // CRAFT RESIN
    // RAJUT
    // COPYWRITING
    public static function importPendaftaran2022()
    {
        $file_excel = public_path('backup/data-pendaftaran-2022.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();

        $angkatan = 2022;
        $gets = Latsar::all();
        $latsars = [];
        foreach ($gets as $get) $latsars[$get->id] = $get;

        DB::beginTransaction();

        foreach ($array_from_excel as $k => $v) {
            if ($k < 3 || $v[2] == null) continue;

            $tanggal = $v[0];
            $latsar = $latsars[$v[1]];
            $nama = $v[2];
            $email = $v[3];
            $no_whatsapp = $v[4];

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
                $user->assignRole([config('app.role_peserta'), config('app.role_binaan')]);
            }

            // insert peserta data //==============================================================
            $peserta = Peserta::where('email', $email)->first();
            if (is_null($peserta)) {
                $peserta = new Peserta();
            }
            $peserta->created_at = $tanggal;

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

            // cek alamat lengkap
            $alamat_lengkap = $v[11];
            $peserta->domisili = $v[10];
            if ($peserta->domisili == 1) { // bandung
                if (is_null($peserta->ktp_alamat_lengkap)) $peserta->ktp_alamat_lengkap = $alamat_lengkap;
            } else {
                if (is_null($peserta->domisili_alamat_lengkap)) $peserta->domisili_alamat_lengkap = $alamat_lengkap;
            }

            // kontak
            if (is_null($peserta->instagram)) $peserta->instagram = $v[12];

            // self assesment
            if (is_null($peserta->alasan)) $peserta->alasan = $v[13];
            if (is_null($peserta->usaha)) $peserta->usaha = $v[14];
            if (is_null($peserta->kendala_usaha)) $peserta->kendala_usaha = $v[15];
            if (is_null($peserta->sekilas_usaha)) $peserta->sekilas_usaha = $v[16];
            if (is_null($peserta->pelatihan_dispora_sebelumnya)) $peserta->pelatihan_dispora_sebelumnya = $v[17];
            if (is_null($peserta->pelatihan_lainnya)) $peserta->pelatihan_lainnya = $v[18];
            if (is_null($peserta->komunitas)) $peserta->komunitas = $v[19];
            if (is_null($peserta->ig_komunitas)) $peserta->ig_komunitas = $v[20];
            if (is_null($peserta->profil_komunitas)) $peserta->profil_komunitas = $v[21];

            // bussines asessment
            if (is_null($peserta->tentang_diri)) $peserta->tentang_diri = $v[22];
            if (is_null($peserta->plus_minus_diri)) $peserta->plus_minus_diri = $v[23];
            if (is_null($peserta->prestasi_diri)) $peserta->prestasi_diri = $v[24];
            if (is_null($peserta->kegagalan)) $peserta->kegagalan = $v[25];
            if (is_null($peserta->impian)) $peserta->impian = $v[26];
            if (is_null($peserta->wawasan_latsar)) $peserta->wawasan_latsar = $v[27];
            if (is_null($peserta->komitmen)) $peserta->komitmen = "Bersedia";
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
                $daftar->nopeserta = static::getNoPeserta(str_replace("3", "2", $latsar->kode));
                $daftar->save();

                // tambah jumlah daftar peserta
                $peserta->jml_daftar = is_null($peserta->jml_daftar) ? 0 : ($peserta->jml_daftar + 1);
                if (is_null($peserta->nopeserta)) $peserta->nopeserta = $daftar->nopeserta;
                $peserta->save();
            }

            // counter
            $total = count($array_from_excel);
            $presen = ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
        DB::commit();
        return true;
    }

    public static function importLolos2022()
    {
        $file_excel = public_path('backup/data-pendaftaran-2022-lolos.xlsx');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_excel);
        $array_from_excel = $spreadsheet->getActiveSheet()->toArray();

        $angkatan = 2022;
        $gets = Latsar::all();
        $latsars = [];
        foreach ($gets as $get) $latsars[$get->id] = $get;

        DB::beginTransaction();

        foreach ($array_from_excel as $k => $v) {
            if ($k < 2 || $v[2] == null) continue;

            $latsar = $latsars[$v[1]];
            $nama = $v[2];
            $email = $v[3];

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
            }
            $user->assignRole([config('app.role_peserta'), config('app.role_binaan')]);

            // insert peserta data //==============================================================
            $peserta = Peserta::where('email', $email)->first();
            if (is_null($peserta)) {
                $peserta = new Peserta();
            }

            // inti
            if (is_null($peserta->user_id)) $peserta->user_id = $user->id;
            $peserta->nama = filterNama($nama);
            $peserta->email = $email;

            if (is_null($peserta->tahapan_daftar)) $peserta->tahapan_daftar = 1;
            if (is_null($peserta->komitmen)) $peserta->komitmen = "Bersedia";
            if (is_null($peserta->persetujuan)) $peserta->persetujuan = 1;

            // detail lain
            if (is_null($peserta->kurasi_pernah_lulus)) $peserta->kurasi_pernah_lulus = 0;
            if (is_null($peserta->bisa_daftar_latsar)) $peserta->bisa_daftar_latsar = 1;
            if (is_null($peserta->kurasi_angkatan)) $peserta->kurasi_angkatan = $angkatan;
            if (is_null($peserta->kurasi_latsar)) $peserta->kurasi_latsar = $latsar->nama;
            if (is_null($peserta->blokir)) $peserta->blokir = 0;
            if (is_null($peserta->edit_data)) $peserta->edit_data = 1;
            if (is_null($peserta->edit_data_nik)) $peserta->edit_data_nik = 1;
            $peserta->save();

            // insert peserta daftar //============================================================
            $daftar = PesertaDaftar::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->first();

            if ($daftar == null) {
                $daftar = new PesertaDaftar();
                $daftar->latsar_id = $latsar->id;
                $daftar->peserta_id = $peserta->id;
                $daftar->tanggal = "2022-01-01";
                $daftar->nopeserta = static::getNoPeserta(str_replace("3", "2", $latsar->kode));
            }

            $daftar->angkatan = $angkatan;
            $daftar->bersedia = 1; // bersedia
            $daftar->kurasi_tahapan = 3; // lolos
            $daftar->status = 1; // lolos
            $daftar->save();

            // insert peserta lolos //=============================================================
            $daftar_lolos = LatsarPeserta::where('latsar_id', $latsar->id)->where('peserta_id', $peserta->id)->first();
            if ($daftar_lolos == null) {
                $daftar_lolos = new LatsarPeserta();
                $daftar_lolos->latsar_id = $latsar->id;
                $daftar_lolos->peserta_id = $peserta->id;
                $daftar_lolos->angkatan = $angkatan;
                $daftar_lolos->save();
            }

            // counter
            $total = count($array_from_excel);
            $presen = ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        // 123,785	
        DB::commit();
        return true;
    }
}
