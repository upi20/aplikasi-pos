<?php

namespace App\Models\Latsar\Kuis;

use App\Models\Latsar\Latsar;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Kegiatan extends Model
{
    use HasFactory, Sluggable, Loggable;

    protected $fillable = [
        'latsar_id',
        'angkatan',
        'nama',
        'slug',
        'dibuka',
        'tanggal',
        'jml_soal',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_kuis_kegiatan';
    const tableName = 'latsar_kuis_kegiatan';
    const image_folder = '/upload/latsar/kuis/kegiatan';
    const image_default = 'upload/latsar/kuis/kegiatan/default.jpg';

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

    public function soals()
    {
        return $this->hasMany(Soal::class, 'kegiatan_id', 'id');
    }

    public function pesertas()
    {
        return $this->hasMany(Peserta::class, 'kegiatan_id', 'id');
    }

    public function dibukaClass()
    {
        $dibuka = $this->attributes['dibuka'];
        return $dibuka == 1 ? 'danger' : ($dibuka == 2 ? 'warning' : 'success');
    }

    public function dibukaText()
    {
        $dibuka = $this->attributes['dibuka'];
        return $dibuka == 1 ? 'Dibuka' : ($dibuka == 2 ? 'Menunggu' : 'Ditutup');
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

        $c_dibuka_str = 'dibuka_str';
        $query[$c_dibuka_str] = <<<SQL
                (if($table.dibuka = 1, 'Dibuka', if($table.dibuka = 2, 'Menunggu', 'Ditutup')))
        SQL;
        $query["{$c_dibuka_str}_alias"] = $c_dibuka_str;

        $c_dibuka_class = 'dibuka_class';
        $query[$c_dibuka_class] = <<<SQL
                (if($table.dibuka = 1, 'danger', if($table.dibuka = 2, 'warning', 'success')))
        SQL;
        $query["{$c_dibuka_class}_alias"] = $c_dibuka_class;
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
            $c_dibuka_str,
            $c_dibuka_class,
            $c_tanggal_str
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
        $filters = ['latsar_id', 'angkatan', 'dibuka'];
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

    public static function sinkronJmlSoal()
    {
        $kegiatans = static::all();
        $total = $kegiatans->count();

        DB::beginTransaction();
        foreach ($kegiatans as $k => $kegiatan) {
            $kegiatan->jml_soal = $kegiatan->soals->count();
            $kegiatan->save();
            $presen =  ($k / $total) * 100;
            echo "$k of $total | $presen %" . PHP_EOL;
        }
        DB::commit();

        return true;
    }

    public function simpanNilaiPeserta()
    {
        $max = $this->pesertas()->select([DB::raw('max(jml_soal_benar+jml_soal_salah) as dijawab'), DB::raw('max(nilai_benar) as nilai_benar')])->first();
        $maxDijawab = 0;
        $maxNilaiBenar = 0;
        $jml_soal = $this->jml_soal;

        if ($max != null) {
            $maxDijawab = $max->dijawab;
            $maxNilaiBenar = $max->nilai_benar;
        }

        // mencari posisi tertinggi pengerjaan soal
        $posisi = 0;
        if ($jml_soal != 0 && $maxDijawab != 0) $posisi = ($maxDijawab / $jml_soal);

        $nilais = $this->pesertas()->with(['peserta.user'])->orderBy('nilai_benar', 'desc')->get();

        foreach ($nilais as $k => $nilai) {
            if ($maxNilaiBenar != 0) {
                $benar = (($nilai->nilai_benar * $posisi) / $maxNilaiBenar) * 100;
                $nilai->nilai = round($benar);
                $nilai->finish = 1;
                $nilai->save();
            }
        }
    }
}
