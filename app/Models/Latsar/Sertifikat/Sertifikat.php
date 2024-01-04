<?php

namespace App\Models\Latsar\Sertifikat;

use App\Models\Latsar\Latsar;
use App\Models\Latsar\Peserta;
use App\Models\Latsar\Sertifikat\Peserta as SertifikatPeserta;
use App\Models\Peserta as ModelsPeserta;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Sertifikat extends Model
{
    use HasFactory, Loggable, Sluggable;

    protected $fillable = [
        'latsar_id',
        'angkatan',
        'nama',
        'slug',
        'tempat',
        'tanggal',
        'ttd',
        'bg_depan',
        'bg_belakang',
        'no_sertifikat',
        'diberikan',
        'keterangan',
        'instansi',
        'pejabat',
        'jabatan',
        'nip',
        'status',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_sertifikat';
    const tableName = 'latsar_sertifikat';
    const image_folder = '/upload/latsar/sertifikat/peserta';
    const image_default = 'upload/latsar/sertifikat/peserta/default.png';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]
        ];
    }

    public function moduls()
    {
        return $this->hasMany(Modul::class, 'sertifikat_id', 'id');
    }

    public function pesertas()
    {
        return $this->hasMany(SertifikatPeserta::class, 'sertifikat_id', 'id');
    }

    public function getUrl($attr)
    {
        $file = $this->attributes[$attr];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function getFile($attr)
    {
        $file = $this->attributes[$attr];
        return $file ? public_path(static::image_folder . '/' . $file) : public_path(static::image_default);
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id', 'id');
    }

    public function sertifikats()
    {
        return $this->hasMany(SertifikatPeserta::class, 'sertifikat_id', 'id');
    }

    public function statusClass()
    {
        $status = $this->attributes['status'];
        return $status == 1 ? 'success' : 'danger';
    }

    public function statusText()
    {
        $status = $this->attributes['status'];
        return $status == 1 ? 'Diterbitkan' : 'Disimpan';
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;
        $t_latsar = Latsar::tableName;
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
        $c_tanggal_str = 'tanggal_str';
        $query = array_merge($query, $date_format_fun('created_at', '%d-%b-%Y', $c_created));
        $query = array_merge($query, $date_format_fun('created_at', '%W, %d %M %Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));
        $query = array_merge($query, $date_format_fun('tanggal', '%d-%b-%Y', $c_tanggal_str));

        $c_latsar = 'latsar';
        $query[$c_latsar] = "$t_latsar.nama";
        $query["{$c_latsar}_alias"] = $c_latsar;

        $c_status_str = 'status_str';
        $query[$c_status_str] = <<<SQL
                (if($table.status = 1, 'Diterbitkan', 'Disimpan'))
        SQL;
        $query["{$c_status_str}_alias"] = $c_status_str;

        $c_status_class = 'status_class';
        $query[$c_status_class] = <<<SQL
                (if($table.status = 1, 'success', 'danger'))
        SQL;
        $query["{$c_status_class}_alias"] = $c_status_class;

        // ttd
        $c_ttd_link = 'ttd_link';
        $query[$c_ttd_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.ttd), '$image_default')
        SQL;
        $query["{$c_ttd_link}_alias"] = $c_ttd_link;

        // bg_depan
        $c_bg_depan_link = 'bg_depan_link';
        $query[$c_bg_depan_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.bg_depan), '$image_default')
        SQL;
        $query["{$c_bg_depan_link}_alias"] = $c_bg_depan_link;

        // bg_belakang
        $c_bg_belakang_link = 'bg_belakang_link';
        $query[$c_bg_belakang_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.bg_belakang), '$image_default')
        SQL;
        $query["{$c_bg_belakang_link}_alias"] = $c_bg_belakang_link;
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
            $c_latsar,
            $c_status_str,
            $c_status_class,
            $c_tanggal_str,
            $c_ttd_link,
            $c_bg_depan_link,
            $c_bg_belakang_link
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = static::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw))
            ->leftJoin($t_latsar, "$t_latsar.id", '=', "$table.latsar_id");

        // Filter =====================================================================================================
        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter custom
        $filters = ['latsar_id', 'angkatan', 'status'];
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

    public static function buatSertifikatPeserta(Sertifikat $sertifikat)
    {

        $table = Peserta::tableName;
        $t_peserta = ModelsPeserta::tableName;

        $pesertas = Peserta::where('latsar_id', $sertifikat->latsar_id)->where('angkatan', $sertifikat->angkatan);
        $pesertas->join($t_peserta, "$t_peserta.id", '=', "$table.peserta_id")->where("$t_peserta.blokir", 0);
        $pesertas = $pesertas->get();
        foreach ($pesertas as $lolos) {
            $model = new SertifikatPeserta();
            $model->sertifikat_id = $sertifikat->id;
            $model->peserta_id = $lolos->peserta_id;
            $model->key = SertifikatPeserta::makeKey();
            $model->save();
        }
        return true;
    }
}
