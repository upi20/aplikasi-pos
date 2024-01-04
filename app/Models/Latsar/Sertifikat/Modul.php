<?php

namespace App\Models\Latsar\Sertifikat;

use App\Models\Latsar\Absensi\Kegiatan;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;

class Modul extends Model
{
    use HasFactory, Loggable, Sluggable;
    protected $fillable = [
        'sertifikat_id',
        'absensi_id',
        'nama',
        'slug',
        'nilai_jpl',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_sertifikat_modul';
    const tableName = 'latsar_sertifikat_modul';
    const image_folder = '/upload/latsar/sertifikat';
    const image_default = 'upload/latsar/sertifikat/default.png';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]
        ];
    }

    public function peserta_nilais()
    {
        return $this->hasMany(PesertaNilai::class, 'modul_id', 'id');
    }

    public function ttdUrl($attr)
    {
        $file = $this->attributes[$attr];
        return $file ? url(static::image_folder . '/' . $file) : asset(static::image_default);
    }

    public function ttdFile($attr)
    {
        $file = $this->attributes[$attr];
        return $file ? public_path(static::image_folder . '/' . $file) : public_path(static::image_default);
    }

    public function sertifikat()
    {
        return $this->belongsTo(Sertifikat::class, 'sertifikat_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(ModulDetail::class, 'modul_id', 'id')->orderBy('no');
    }

    public function absensi()
    {
        return $this->belongsTo(Kegiatan::class, 'absensi_id', 'id');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;
        $t_kegiatan = Kegiatan::tableName;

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
        $query = array_merge($query, $date_format_fun('created_at', '%d-%b-%Y', $c_created));
        $query = array_merge($query, $date_format_fun('created_at', '%W, %d %M %Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));

        $c_kegiatan_nama = 'kegiatan_nama';
        $query[$c_kegiatan_nama] = "$t_kegiatan.nama";
        $query["{$c_kegiatan_nama}_alias"] = $c_kegiatan_nama;

        $c_kegiatan_tanggal = 'kegiatan_tanggal';
        $query[$c_kegiatan_tanggal] = "$t_kegiatan.tanggal";
        $query["{$c_kegiatan_tanggal}_alias"] = $c_kegiatan_tanggal;

        $c_kegiatan_tanggal_str = 'kegiatan_tanggal_str';
        $query[$c_kegiatan_tanggal_str] = "(DATE_FORMAT($t_kegiatan.tanggal, '%d-%b-%Y'))";
        $query["{$c_kegiatan_tanggal_str}_alias"] = $c_kegiatan_tanggal_str;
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
            $c_kegiatan_nama,
            $c_kegiatan_tanggal,
            $c_kegiatan_tanggal_str
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = static::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw))
            ->leftJoin($t_kegiatan, "$t_kegiatan.id", '=', "$table.absensi_id");

        // Filter =====================================================================================================
        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter ini menurut data model filter
        $f = [
            $c_kegiatan_nama
        ];

        // loop filter
        foreach ($f as $v) {
            if ($f_c($v) !== false) {
                $model->whereRaw("{$query[$v]}='{$f_c($v)}'");
            }
        }

        // filter custom
        $filters = ['sertifikat_id'];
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
}
