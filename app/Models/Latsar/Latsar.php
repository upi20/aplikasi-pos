<?php

namespace App\Models\Latsar;

use App\Models\Latsar\Absensi\Absensi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Cviebrock\EloquentSluggable\Sluggable;

class Latsar extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'kode',
        'nama',
        'slug',
        'foto',
        'angkatan_sekarang',
        'dibuka',
        'deskripsi',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar';
    const tableName = 'latsar';
    const image_folder = '/upload/latsar';
    const image_default = 'upload/latsar/default.png';
    const migration = '2023_06_08_150936_create_latsar_table';
    const seeder = 'LatsarTableSeeder';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'nama'
            ]
        ];
    }

    public function fotoUrl()
    {
        $foto = $this->attributes['foto'];
        return $foto ? url(static::image_folder . '/' . $foto) : static::image_default;
    }

    public function daftar()
    {
        return $this->hasMany(PesertaDaftar::class, 'latsar_id', 'id');
    }

    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'latsar_id', 'id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'latsar_id', 'id');
    }

    public function dibukaClass()
    {
        $dibuka = $this->attributes['dibuka'];
        return $dibuka == 1 ? 'success' : ($dibuka == 2 ? 'primary' : 'danger');
    }

    public function dibukaText()
    {
        $dibuka = $this->attributes['dibuka'];
        return $dibuka == 1 ? 'Dibuka' : ($dibuka == 2 ? 'Diumukan' : 'Ditutup');
    }

    public static function datatable(Request $request): mixed
    {
        $query = [];
        // list table
        $table = static::tableName;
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
        $query = array_merge($query, $date_format_fun('created_at', '%d-%b-%Y', $c_created));
        $query = array_merge($query, $date_format_fun('created_at', '%W, %d %M %Y %H:%i:%s', $c_created_str));
        $query = array_merge($query, $date_format_fun('updated_at', '%d-%b-%Y', $c_updated));
        $query = array_merge($query, $date_format_fun('updated_at', '%W, %d %M %Y %H:%i:%s', $c_updated_str));

        $c_dibuka_str = 'dibuka_str';
        $query[$c_dibuka_str] = <<<SQL
                (if($table.dibuka = 1, 'Dibuka', if($table.dibuka = 2, 'Diumukan', 'Ditutup')))
        SQL;
        $query["{$c_dibuka_str}_alias"] = $c_dibuka_str;

        $c_dibuka_class = 'dibuka_class';
        $query[$c_dibuka_class] = <<<SQL
                (if($table.dibuka = 1, 'success', if($table.dibuka = 2, 'primary', 'danger')))
        SQL;
        $query["{$c_dibuka_class}_alias"] = $c_dibuka_class;
        // foto
        $c_foto_link = 'foto_link';
        $query[$c_foto_link] = <<<SQL
                ifnull(concat('$base_url_image_folder',$table.foto), '$image_default')
        SQL;
        $query["{$c_foto_link}_alias"] = $c_foto_link;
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
            $c_dibuka_str,
            $c_dibuka_class,
            $c_foto_link,
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = static::select(array_merge([
            DB::raw("$table.*"),
        ], $to_db_raw));

        // Filter =====================================================================================================
        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter custom
        $filters = ['dibuka'];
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
