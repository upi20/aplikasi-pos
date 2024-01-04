<?php

namespace App\Models\Latsar\Absensi;

use App\Models\Latsar\Latsar;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'latsar_id',
        'angkatan',
        'key',
        'nama',
        'slug',
        'tanggal',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_absensi_kegiatan';
    const tableName = 'latsar_absensi_kegiatan';
    const image_folder = '/upload/latsar/absensi/kegiatan';
    const image_default = 'upload/latsar/absensi/kegiatan/default.jpg';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]
        ];
    }

    public function latsar()
    {
        return $this->belongsTo(Latsar::class, 'latsar_id', 'id');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;
        $t_latsar = Latsar::tableName;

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
            $c_tanggal_str,
            $c_latsar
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
        $filters = ['latsar_id', 'angkatan'];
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

    public static function getNilai($time = null)
    {
        if ($time == null) $time = date('H:i:s');
        $get = Rule::whereRaw("'$time' <= sampai")->first();
        $nilai = 0;
        if ($get != null) $nilai = $get->nilai;
        return $nilai;
    }

    public static function makeKey(): string
    {
        $loop = true;
        $result = '';
        while ($loop) {
            $result = Str::uuid();
            $result = str_replace('$', '', $result);
            $result = str_replace('&', '', $result);
            $result = str_replace('/', '', $result);

            $cek = static::where('key', $result)->count();
            if ($cek <= 0) $loop = false;
        }

        return $result;
    }
}
