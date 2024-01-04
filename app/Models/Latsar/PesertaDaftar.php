<?php

namespace App\Models\Latsar;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

use App\Models\Address\District;
use App\Models\Address\Province;
use App\Models\Address\Regencie;
use App\Models\Address\Village;
use App\Models\ExportDataHistory;
use App\Models\Latsar\Latsar;
use App\Models\Latsar\Tugas\PesertaSubmit;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;


use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class PesertaDaftar extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'latsar_id',
        'peserta_id',
        'tanggal',
        'angkatan',
        'status',
        'status_catatan',
        'nopeserta',
        'kurasi_tahapan',
        'nilai_alasan',
        'nilai_usaha',
        'nilai_pelatihan_dispora_sebelumnya',
        'nilai_pelatihan_lainnya',
        'nilai_tentang_diri',
        'nilai_impian',
        'nilai_wawasan_latsar',
        'nilai_harapan',
        'nilai_satusatunya',
        'nilai_jika_tidak_jadi_pengusaha',
        'nilai_bidang',
        'nilai_total',
        'bersedia',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_peserta_daftar';
    const tableName = 'latsar_peserta_daftar';
    const image_folder = '/upload/latsar/peserta/daftar';
    const image_default = 'upload/latsar/peserta/daftar/default.jpg';
    const migration = '2023_06_08_172543_create_latsar_peserta_daftar_table';
    const seeder = 'LatsarPesertaDaftarTableSeeder';

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id', 'id');
    }

    public function latsar()
    {
        return $this->belongsTo(Latsar::class, 'latsar_id', 'id');
    }

    public function statusClass()
    {
        $status = $this->attributes['status'];
        return $status == 0 ? 'primary' : ($status == 1 ? 'success' : 'danger');
    }

    public function statusText()
    {
        $status = $this->attributes['status'];
        return $status == 0 ? 'Dikirim' : ($status == 1 ? 'Lolos' : 'Tidak Lolos');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = Peserta::tableName;
        $t_daftar = static::tableName;
        $t_latsar = Latsar::tableName;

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

        $base_url_image_folder = url(str_replace('./', '', Peserta::image_folder)) . '/';
        $image_default = url(Peserta::image_default);
        $base_url_submit_folder = url(str_replace('./', '', PesertaSubmit::file_folder)) . '/';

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

        $c_compro_link = 'compro_link';
        $query[$c_compro_link] = <<<SQL
                concat('$base_url_submit_folder',$table.compro)
            SQL;
        $query["{$c_compro_link}_alias"] = $c_compro_link;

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
                (if($table.usia_saat_daftar >= $min_usia and $table.usia_saat_daftar <= $max_usia, 'text-success', 'text-danger'))
            SQL;
        $query["{$c_tanggal_lahir_class}_alias"] = $c_tanggal_lahir_class;

        // pendaftaran ==============
        $c_peserta_id = 'peserta_id';
        $query[$c_peserta_id] = "$t_daftar.peserta_id";
        $query["{$c_peserta_id}_alias"] = $c_peserta_id;

        $c_latsar_id = 'latsar_id';
        $query[$c_latsar_id] = "$t_daftar.latsar_id";
        $query["{$c_latsar_id}_alias"] = $c_latsar_id;

        $c_angkatan = 'angkatan';
        $query[$c_angkatan] = "$t_daftar.angkatan";
        $query["{$c_angkatan}_alias"] = $c_angkatan;

        $c_id = 'daftar_id';
        $query[$c_id] = "$t_daftar.id";
        $query["{$c_id}_alias"] = $c_id;

        $c_kurasi_class = 'kurasi_class';
        $query[$c_kurasi_class] = <<<SQL
                (if($t_daftar.status = 0, 'text-primary', if($t_daftar.status = 1, 'text-success', 'text-danger')))
            SQL;
        $query["{$c_kurasi_class}_alias"] = $c_kurasi_class;

        $c_daftar_status = 'daftar_status';
        $query[$c_daftar_status] = "$t_daftar.status";
        $query["{$c_daftar_status}_alias"] = $c_daftar_status;

        $c_daftar_status_catatan = 'daftar_status_catatan';
        $query[$c_daftar_status_catatan] = "$t_daftar.status_catatan";
        $query["{$c_daftar_status_catatan}_alias"] = $c_daftar_status_catatan;

        $c_daftar_angkatan = 'daftar_angkatan';
        $query[$c_daftar_angkatan] = "$t_daftar.angkatan";
        $query["{$c_daftar_angkatan}_alias"] = $c_daftar_angkatan;

        $c_daftar_nopeserta = 'daftar_nopeserta';
        $query[$c_daftar_nopeserta] = "$t_daftar.nopeserta";
        $query["{$c_daftar_nopeserta}_alias"] = $c_daftar_nopeserta;

        $c_kurasi_text = 'kurasi_text';
        $query[$c_kurasi_text] = <<<SQL
                (if($t_daftar.status = 0, 'Dikirim', if($t_daftar.status = 1, 'Lolos', 'Tidak Lolos')))
            SQL;
        $query["{$c_kurasi_text}_alias"] = $c_kurasi_text;

        $c_latsar = 'latsar';
        $query[$c_latsar] = "$t_latsar.nama";
        $query["{$c_latsar}_alias"] = $c_latsar;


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

        // Kurasi Tahapan 1
        $c_kurasi_tahapan1_text = 'kurasi_tahapan1_text';
        $query[$c_kurasi_tahapan1_text] = <<<SQL
               (if($t_daftar.kurasi_tahapan = 0, 'Belum Diproses',
                    if($t_daftar.kurasi_tahapan = 1 && $t_daftar.status = 2, 'Tidak Lolos',
                        if($t_daftar.kurasi_tahapan > 1, 'Lolos', 'Tidak Diketahui'))))
        SQL;
        $query["{$c_kurasi_tahapan1_text}_alias"] = $c_kurasi_tahapan1_text;

        $c_kurasi_tahapan1_class = 'kurasi_tahapan1_class';
        $query[$c_kurasi_tahapan1_class] = <<<SQL
               (if($t_daftar.kurasi_tahapan = 0, 'primary',
                    if($t_daftar.kurasi_tahapan = 1 && $t_daftar.status = 2, 'danger',
                        if($t_daftar.kurasi_tahapan > 1, 'success', 'warning'))))
        SQL;
        $query["{$c_kurasi_tahapan1_class}_alias"] = $c_kurasi_tahapan1_class;

        // Kurasi Tahapan 2
        $c_kurasi_tahapan2_text = 'kurasi_tahapan2_text';
        $query[$c_kurasi_tahapan2_text] = <<<SQL
               (if($t_daftar.kurasi_tahapan = 2 && $t_daftar.status = 0, 'Belum Diproses',
                    if($t_daftar.kurasi_tahapan = 2 && $t_daftar.status = 2, 'Tidak Lolos',
                        if($t_daftar.kurasi_tahapan > 2, 'Lolos', 'Tidak Diketahui'))))
        SQL;
        $query["{$c_kurasi_tahapan2_text}_alias"] = $c_kurasi_tahapan2_text;

        $c_kurasi_tahapan2_class = 'kurasi_tahapan2_class';
        $query[$c_kurasi_tahapan2_class] = <<<SQL
               (if($t_daftar.kurasi_tahapan = 2 && $t_daftar.status = 0, 'primary',
                    if($t_daftar.kurasi_tahapan = 2 && $t_daftar.status = 2, 'danger',
                        if($t_daftar.kurasi_tahapan > 2, 'success', 'warning'))))
        SQL;
        $query["{$c_kurasi_tahapan2_class}_alias"] = $c_kurasi_tahapan2_class;


        // daftar nilai
        $c_nilai_alasan = 'nilai_alasan';
        $query[$c_nilai_alasan] = "$t_daftar.nilai_alasan";
        $query["{$c_nilai_alasan}_alias"] = $c_nilai_alasan;

        $c_nilai_usaha = 'nilai_usaha';
        $query[$c_nilai_usaha] = "$t_daftar.nilai_usaha";
        $query["{$c_nilai_usaha}_alias"] = $c_nilai_usaha;

        $c_nilai_pelatihan_dispora_sebelumnya = 'nilai_pelatihan_dispora_sebelumnya';
        $query[$c_nilai_pelatihan_dispora_sebelumnya] = "$t_daftar.nilai_pelatihan_dispora_sebelumnya";
        $query["{$c_nilai_pelatihan_dispora_sebelumnya}_alias"] = $c_nilai_pelatihan_dispora_sebelumnya;

        $c_nilai_pelatihan_lainnya = 'nilai_pelatihan_lainnya';
        $query[$c_nilai_pelatihan_lainnya] = "$t_daftar.nilai_pelatihan_lainnya";
        $query["{$c_nilai_pelatihan_lainnya}_alias"] = $c_nilai_pelatihan_lainnya;

        $c_nilai_tentang_diri = 'nilai_tentang_diri';
        $query[$c_nilai_tentang_diri] = "$t_daftar.nilai_tentang_diri";
        $query["{$c_nilai_tentang_diri}_alias"] = $c_nilai_tentang_diri;

        $c_nilai_impian = 'nilai_impian';
        $query[$c_nilai_impian] = "$t_daftar.nilai_impian";
        $query["{$c_nilai_impian}_alias"] = $c_nilai_impian;

        $c_nilai_wawasan_latsar = 'nilai_wawasan_latsar';
        $query[$c_nilai_wawasan_latsar] = "$t_daftar.nilai_wawasan_latsar";
        $query["{$c_nilai_wawasan_latsar}_alias"] = $c_nilai_wawasan_latsar;

        $c_nilai_harapan = 'nilai_harapan';
        $query[$c_nilai_harapan] = "$t_daftar.nilai_harapan";
        $query["{$c_nilai_harapan}_alias"] = $c_nilai_harapan;

        $c_nilai_satusatunya = 'nilai_satusatunya';
        $query[$c_nilai_satusatunya] = "$t_daftar.nilai_satusatunya";
        $query["{$c_nilai_satusatunya}_alias"] = $c_nilai_satusatunya;

        $c_nilai_jika_tidak_jadi_pengusaha = 'nilai_jika_tidak_jadi_pengusaha';
        $query[$c_nilai_jika_tidak_jadi_pengusaha] = "$t_daftar.nilai_jika_tidak_jadi_pengusaha";
        $query["{$c_nilai_jika_tidak_jadi_pengusaha}_alias"] = $c_nilai_jika_tidak_jadi_pengusaha;

        $c_nilai_bidang = 'nilai_bidang';
        $query[$c_nilai_bidang] = "$t_daftar.nilai_bidang";
        $query["{$c_nilai_bidang}_alias"] = $c_nilai_bidang;

        $c_nilai_total = 'nilai_total';
        $query[$c_nilai_total] = "$t_daftar.nilai_total";
        $query["{$c_nilai_total}_alias"] = $c_nilai_total;

        $c_bersedia = 'bersedia';
        $query[$c_bersedia] = "$t_daftar.bersedia";
        $query["{$c_bersedia}_alias"] = $c_bersedia;

        $c_bersedia_class = 'bersedia_class';
        $query[$c_bersedia_class] = <<<SQL
                (if($t_daftar.bersedia = 0, 'primary', if($t_daftar.bersedia = 1, 'success', if($t_daftar.bersedia = 3, 'warning', 'danger'))))
            SQL;
        $query["{$c_bersedia_class}_alias"] = $c_bersedia_class;

        $c_bersedia_text = 'bersedia_text';
        $query[$c_bersedia_text] = <<<SQL
                (if($t_daftar.bersedia = 0, 'Belum Diproses', if($t_daftar.bersedia = 1, 'Bersedia', if($t_daftar.bersedia = 3, 'Ditanyakan', 'Tidak Bersedia'))))
            SQL;
        $query["{$c_bersedia_text}_alias"] = $c_bersedia_text;
        // ========================================================================================================


        // ========================================================================================================
        // select raw as alias
        $sraa = function (string $col) use ($query): string {
            return $query[$col] . ' as ' . $query[$col . '_alias'];
        };
        $model_filter = [
            $c_daftar_nopeserta,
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
            $c_peserta_id,
            $c_latsar_id,
            $c_angkatan,
            $c_id,
            $c_kurasi_class,
            $c_daftar_status,
            $c_daftar_status_catatan,
            $c_kurasi_text,
            $c_daftar_angkatan,
            $c_latsar,

            $c_blokir_str,
            $c_blokir_class,

            $c_foto_profile_link,

            $c_kurasi_pernah_lulus_str,
            $c_kurasi_pernah_lulus_class,


            // tugas
            $c_compro_link,

            $c_kurasi_tahapan1_text,
            $c_kurasi_tahapan1_class,
            $c_kurasi_tahapan2_text,
            $c_kurasi_tahapan2_class,

            // nilai
            $c_nilai_alasan,
            $c_nilai_usaha,
            $c_nilai_pelatihan_dispora_sebelumnya,
            $c_nilai_pelatihan_lainnya,
            $c_nilai_tentang_diri,
            $c_nilai_impian,
            $c_nilai_wawasan_latsar,
            $c_nilai_harapan,
            $c_nilai_satusatunya,
            $c_nilai_jika_tidak_jadi_pengusaha,
            $c_nilai_bidang,
            $c_nilai_total,

            // bersedia
            $c_bersedia,
            $c_bersedia_class,
            $c_bersedia_text,
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = Peserta::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw))
            ->join($t_daftar, "$t_daftar.peserta_id", "=", "$table.id")
            ->join($t_latsar, "$t_daftar.latsar_id", "=", "$t_latsar.id")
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

        // filter umur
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

        // surat domisili
        if (isset($filter['domisili_file'])) {
            if ($filter['domisili_file'] == 1) {
                $model->whereNotNull("$table.domisili_file");
            } else {
                $model->whereNull("$table.domisili_file");
            }
        }

        if (isset($filter['ktp_file'])) {
            if ($filter['ktp_file'] == 1) {
                $model->whereNotNull("$table.ktp_file");
            } else {
                $model->whereNull("$table.ktp_file");
            }
        }

        // kurasi tahapan 1
        if (isset($filter['status_kurasi_tahapan1'])) {
            $status = $filter['status_kurasi_tahapan1'];
            // belum di proses
            if ($status == 0) $model->whereKurasiTahapan(0);

            // lolos
            else if ($status == 1) {
                $model->where('kurasi_tahapan', '>', 1);
            }

            // tidak lolos
            else if ($status == 2) {
                $model->whereKurasiTahapan(1);
                $model->whereStatus(2);
            }
        }

        // kurasi tahapan 2
        if (isset($filter['status_kurasi_tahapan2'])) {
            $status = $filter['status_kurasi_tahapan2'];
            // belum di proses
            if ($status == 0) {
                $model->whereKurasiTahapan(2);
                $model->whereStatus(0);
            }

            // lolos
            else if ($status == 1) {
                $model->whereKurasiTahapan(3);
            }

            // tidak lolos
            else if ($status == 2) {
                $model->whereKurasiTahapan(2);
                $model->whereStatus(2);
            }
        }

        // Page tahapan kurasi
        if (isset($filter['kurasi_tahapan_page'])) {
            $tahapan = $filter['kurasi_tahapan_page'];
            // tahapan 2
            if ($tahapan == 2) {
                $model->where('kurasi_tahapan', '>', 1);
            }
        }


        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter ini menurut data model filter
        $f = [
            $c_peserta_id,
            $c_latsar_id,
            $c_angkatan,
            $c_daftar_status,
            $c_bersedia,
        ];

        // loop filter
        foreach ($f as $v) {
            if ($f_c($v) !== false) {
                $model->whereRaw("{$query[$v]}='{$f_c($v)}'");
            }
        }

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
            'kurasi_angkatan',
            'blokir',
            'jenis_kelamin',
            'agama',
            'pendidikan_terakhir',
            'kurasi_pernah_lulus',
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
            $search = str_replace("'", "\\'", $search);

            // tambah pencarian
            $static = new Peserta();
            $search_add = $static->getFillable();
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
            // __('peserta.item.nik'),
            "Pelatihan Dasar",
            __('peserta.item.nama'),
            'Alamat Lengkap',
            __('peserta.item.email'),
            __('peserta.item.no_whatsapp'),
            "Kurasi",
            "Catatan",

            // __('peserta.item.tempat_lahir'),
            // __('peserta.item.tanggal_lahir'),
            // __('peserta.item.usia_saat_daftar'),
            // __('peserta.item.jenis_kelamin'),
            // __('peserta.item.agama'),
            // __('peserta.item.pendidikan_terakhir'),
            // __('peserta.item.ktp_provinsi_id'),
            // __('peserta.item.ktp_kab_kot_id'),
            // __('peserta.item.ktp_kecamatan_id'),
            // __('peserta.item.ktp_des_kel_id'),
            // __('peserta.item.ktp_alamat_lengkap'),
            // __('peserta.item.ktp_rt'),
            // __('peserta.item.ktp_rw'),
            // __('peserta.item.ktp_file'),
            // __('peserta.item.ktp_ada'),
            // __('peserta.item.kk_file'),
            // __('peserta.item.domisili'),
            // __('peserta.item.domisili_provinsi_id'),
            // __('peserta.item.domisili_kab_kot_id'),
            // __('peserta.item.domisili_kecamatan_id'),
            // __('peserta.item.domisili_des_kel_id'),
            // __('peserta.item.domisili_alamat_lengkap'),
            // __('peserta.item.domisili_rt'),
            // __('peserta.item.domisili_rw'),
            // __('peserta.item.domisili_file'),
            // __('peserta.item.instagram'),
            // __('peserta.item.facebook'),
            // __('peserta.item.twitter'),
            // __('peserta.item.alasan'),
            // __('peserta.item.usaha'),
            // __('peserta.item.kendala_usaha'),
            // __('peserta.item.sekilas_usaha'),
            // __('peserta.item.produk'),
            // __('peserta.item.pelatihan_dispora_sebelumnya'),
            // __('peserta.item.pelatihan_lainnya'),
            // __('peserta.item.komunitas'),
            // __('peserta.item.ig_komunitas'),
            // __('peserta.item.profil_komunitas'),
            // __('peserta.item.tentang_diri'),
            // __('peserta.item.plus_minus_diri'),
            // __('peserta.item.prestasi_diri'),
            // __('peserta.item.kegagalan'),
            // __('peserta.item.impian'),
            // __('peserta.item.wawasan_latsar'),
            // __('peserta.item.komitmen'),
            // __('peserta.item.anak_ke_berapa'),
            // __('peserta.item.anak_ke_berapa_dari'),
            // __('peserta.item.harapan'),
            // __('peserta.item.pengertian_pengusaha'),
            // __('peserta.item.satusatunya'),
            // __('peserta.item.cocok_pengusaha'),
            // __('peserta.item.jika_tidak_jadi_pengusaha'),
            // __('peserta.item.bidang'),
            // __('peserta.item.bidang_spesifik'),
            // __('peserta.item.pekerjaan_saat_ini'),
            // __('peserta.item.persetujuan'),
            // __('peserta.item.kurasi_pernah_lulus'),
            // __('peserta.item.bisa_daftar_latsar'),
            // __('peserta.item.jml_daftar'),
            // __('peserta.item.kurasi_angkatan'),
            // __('peserta.item.kurasi_latsar'),
            // __('peserta.item.blokir'),
            // __('peserta.item.edit_data'),
            // __('peserta.item.edit_data_nik'),
            // "NIB",
            // "Compro",
        ];

        // laporan baru
        $row = 1;
        $col_start = "A";
        $col_end = $excelColumn(count($headers));

        $title_excel = "Export Pendaftar Cempor Dispora Kota Bandung";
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
        $row++;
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
        // $sheet->getStyle($col_start . $row . ":" . $col_end . $row)->applyFromArray($styleArray);

        // apply header
        for ($i = 0; $i < count($headers); $i++) {
            $sheet->setCellValue($excelColumn($i + 1) . ($row - 1), $headers[$i]);
            // $sheet->setCellValue($excelColumn($i + 1) . $row, ($i + 1));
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
        $start_tabel = $row;
        foreach ($details as $detail) {
            $c = 1;

            $sheet->setCellValue($excelColumn($c) . "$row", $row - 3);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->latsar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nik);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nama);
            // alamat ktp
            $alamat_ktp = $detail->ktp_alamat_lengkap;
            $alamat_ktp .= $detail->ktp_rt == null ? null : ", Rt. $detail->ktp_rt";
            $alamat_ktp .= $detail->ktp_rw == null ? null : "/Rw. $detail->ktp_rw";
            $alamat_ktp .= $detail->ktp_des_kel == null ? null : ", Desa/kel. $detail->ktp_des_kel";
            $alamat_ktp .= $detail->ktp_kecamatan == null ? null : ", Kec. $detail->ktp_kecamatan";
            $alamat_ktp .= $detail->ktp_kab_kot == null ? null : ", Kab/Kota. $detail->ktp_kab_kot";
            $alamat_ktp .= $detail->ktp_provinsi == null ? null : ", Prov. $detail->ktp_provinsi";
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $alamat_ktp);

            // alamat domisili
            $alamat_domisili = $detail->domisili_alamat_lengkap;
            $alamat_domisili .= $detail->domisili_rt == null ? null : ", Rt. $detail->domisili_rt";
            $alamat_domisili .= $detail->domisili_rw == null ? null : "/Rw. $detail->domisili_rw";
            $alamat_domisili .= $detail->domisili_des_kel == null ? null : ", Desa/kel. $detail->domisili_des_kel";
            $alamat_domisili .= $detail->domisili_kecamatan == null ? null : ", Kec. $detail->domisili_kecamatan";
            $alamat_domisili .= $detail->domisili_kab_kot == null ? null : ", Kab/Kota. $detail->domisili_kab_kot";
            $alamat_domisili .= $detail->domisili_provinsi == null ? null : ", Prov. $detail->domisili_provinsi";

            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili == '1' ? $alamat_ktp : $alamat_domisili);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->email);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->no_whatsapp);
            $sheet->getCell($excelColumn($c) . "$row")->getHyperlink()->setUrl(route('admin.setting.wa.send', $detail->email));

            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tempat_lahir);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tanggal_lahir);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->usia_saat_daftar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jenis_kelamin);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->agama);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pendidikan_terakhir);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_provinsi);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_kab_kot);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_kecamatan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_des_kel);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_alamat_lengkap);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_rt);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_rw);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ktp_file_link);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", ($detail->ktp_ada ? 'Ya' : 'Tidak'));
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kk_file_link);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_str);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_provinsi);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_kab_kot);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_kecamatan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_des_kel);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_alamat_lengkap);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_rt);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_rw);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->domisili_file_link);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->instagram);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->facebook);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->twitter);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->alasan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->usaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kendala_usaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->sekilas_usaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->produk);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pelatihan_dispora_sebelumnya);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pelatihan_lainnya);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->komunitas);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->ig_komunitas);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->profil_komunitas);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->tentang_diri);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->plus_minus_diri);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->prestasi_diri);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kegagalan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->impian);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->wawasan_latsar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->komitmen);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->anak_ke_berapa);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->anak_ke_berapa_dari);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->harapan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pengertian_pengusaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->satusatunya);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->cocok_pengusaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jika_tidak_jadi_pengusaha);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bidang);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bidang_spesifik);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->pekerjaan_saat_ini);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->persetujuan);
            // // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_pernah_lulus_str);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->bisa_daftar_latsar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->jml_daftar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_angkatan);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_latsar);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->blokir);
            // // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data);
            // // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data_nik);
            // // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->edit_data_nik);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->nib);
            // $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->compro_link);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->kurasi_text);
            $sheet->setCellValue($excelColumn(++$c) . "$row", $detail->daftar_status_catatan);

            if ($detail->blokir) {
                $spreadsheet->getActiveSheet()->getStyle($col_start . $row . ":" .  $col_end . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF0000');
            }
            $row++;
        }

        // format
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_start . $row - 1)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // border all data
        $sheet->getStyle($col_start . $start_tabel . ":" . $col_end . $row - 1)->applyFromArray($styleArray);


        // function for width column
        function w($width)
        {
            return 0.71 + $width;
        }

        // set width column
        // for ($i = 65; $i < (65 + count($headers)); $i++) {
        // $spreadsheet->getActiveSheet()->getColumnDimension("A")->setAutoSize(true);
        // $spreadsheet->getActiveSheet()->getColumnDimension("B")->setAutoSize(true);
        // $spreadsheet->getActiveSheet()->getColumnDimension("C")->setAutoSize(true);
        // $spreadsheet->getActiveSheet()->getColumnDimension("D")->setAutoSize(true);
        // }

        for ($i = 0; $i < count($headers); $i++) {
            $spreadsheet->getActiveSheet()->getColumnDimension($excelColumn($i + 1))->setAutoSize(true);
        }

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
        $save->modul = "Pendaftaran";
        $save->save();

        return redirect($save->fileUrl());
    }

    public static function sinkronPendaftaran()
    {
        DB::beginTransaction();
        $tidakLolos = static::with(['peserta'])->whereStatus(2)->get();
        $lolos = static::whereStatus(1)->get();


        $total = count($tidakLolos);
        foreach ($tidakLolos as $k => $daftar) {
            $min_usia = setting_get('latsar.pendaftaran.usia.min', 16);
            $max_usia = setting_get('latsar.pendaftaran.usia.max', 30);
            $peserta = $daftar->peserta;
            $usia_peserta = $peserta->usia_saat_daftar;

            // kurasi usia
            if ($usia_peserta < $min_usia || $usia_peserta > $max_usia || $daftar->status_catatan != null) {
                $daftar->kurasi_tahapan = 1;
            } else {
                $daftar->kurasi_tahapan = 2;
            }

            $daftar->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }

        $total = count($lolos);
        foreach ($lolos as $k => $daftar) {
            $daftar->kurasi_tahapan = 3;
            $daftar->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
        // cek kurasi umur
        DB::commit();

        return "Oke";
    }
}
