<?php

namespace App\Models\Latsar\Tugas;

use App\Models\Peserta as ModelsPeserta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use App\Models\Latsar\Peserta as LatsarPeserta;
use App\Models\Peserta as ModelPeserta;

class Peserta extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'latsar_id',
        'kegiatan_id',
        'peserta_id',
        'peserta_latsar_id',
        'nilai',
        'status',
        'status_waktu',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_tugas_peserta';
    const tableName = 'latsar_tugas_peserta';
    const file_folder =  '/upload/latsar/tugas';

    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'kegiatan_id', 'id');
    }

    public function peserta()
    {
        return $this->belongsTo(ModelsPeserta::class, 'peserta_id', 'id');
    }

    public function setAllDataNull()
    {
        foreach ($this->getFillable() as $v) $this->{$v} = null;
        return $this;
    }

    public function statusClass()
    {
        $status = $this->attributes['status'];
        if (is_null($status)) {
            return 'danger';
        } else if ($status == 1) {
            return 'primary';
        } else if ($status == 2) {
            return 'success';
        } else {
            return 'warning';
        }
    }

    public function statusText()
    {
        $status = $this->attributes['status'];
        if (is_null($status)) {
            return 'Dibuka';
        } else if ($status == 1) {
            return 'Revisi';
        } else if ($status == 2) {
            return 'Dinilai';
        } else {
            return 'Diserahkan';
        }
    }
    public static function datatable_v2(Request $request)
    {
        $angkatan = $request->angkatan;
        $latsar_id = $request->latsar_id;
        $blokir = $request->blokir;
        // get kegiatan
        $kegiatans = Tugas::where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('tanggal')->get();

        $kegiatans = $kegiatans->map(function ($query) {
            $query->tanggal_str = carbon_parse($query->tanggal, 'd-m-Y');
            return $query;
        });

        // get peserta
        $pesertas = LatsarPeserta::with(['peserta', 'tugas_nilai.tugas' => function ($query) use ($latsar_id) {
            $query->where('latsar_id', $latsar_id);
        }])->where('angkatan', $angkatan)->where('latsar_id', $latsar_id)->orderBy('peserta_id')->get();

        // results
        $results = [];
        foreach ($pesertas as $v) {
            // sort kegiatan
            $peserta = $v->peserta;
            if ($blokir == 1) {
                if ($peserta->blokir == 0) continue;
            } else if ($blokir === "0") {
                if ($peserta->blokir == 1) continue;
            }

            // results
            $tugases = [];
            $sum = 0;
            $sum_str = '';
            foreach ($kegiatans as $k) {
                $nilai = null;
                foreach ($v->tugas_nilai ?? [] as $n) {
                    if ($n->kegiatan_id == $k->id) $nilai = $n;
                }
                if ($nilai != null) {
                    $sum += $nilai->nilai;
                    $sum_str .= (($sum_str == '' ? '' : " + ") . "{$nilai->tugas->nama}: $nilai->nilai");
                }
                $k->nilai = $nilai;
                $tugases[] = $k->toArray();
            }
            $peserta->tugases = $tugases;
            $peserta->nilai_sum = $sum;
            $peserta->nilai_sum_str = $sum_str;
            $results[] = $peserta->toArray();
        }
        $body = $results;
        $header = $kegiatans;
        return compact('header', 'body');
    }


    public static function datatable(Request $request): mixed
    {
        $tugas = Tugas::findOrFail($request->tugas_id);
        $latsar_id = $tugas->latsar_id;

        $query = [];
        // list table
        $table = ModelPeserta::tableName;
        $t_tugas_peserta = static::tableName;
        $t_latsar_peserta = LatsarPeserta::tableName;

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

        $c_tugas_peserta_id = 'tugas_peserta_id';
        $query[$c_tugas_peserta_id] = "$t_tugas_peserta.id";
        $query["{$c_tugas_peserta_id}_alias"] = $c_tugas_peserta_id;

        // nilai
        $c_nilai = 'nilai';
        $query[$c_nilai] = "$t_tugas_peserta.nilai";
        $query["{$c_nilai}_alias"] = $c_nilai;

        $c_waktu_str = 'waktu_str';
        $query[$c_waktu_str] = <<<SQL
                (DATE_FORMAT($t_tugas_peserta.status_waktu, '%d-%b-%Y %H:%i:%s'))
        SQL;
        $query["{$c_waktu_str}_alias"] = $c_waktu_str;

        // status
        $c_status = 'status';
        $query[$c_status] = "$t_tugas_peserta.status";
        $query["{$c_status}_alias"] = $c_status;

        $c_status_str = 'status_str';
        $query[$c_status_str] = <<<SQL
                (if($t_tugas_peserta.status = 0, 'Diserahkan',
                    if($t_tugas_peserta.status = 1, 'Revisi',
                        if($t_tugas_peserta.status = 2, 'Dinilai',
                            if($t_tugas_peserta.id is null, 'Belum Dibuka', 'Dibuka')))))
        SQL;
        $query["{$c_status_str}_alias"] = $c_status_str;

        $c_status_class = 'status_class';
        $query[$c_status_class] = <<<SQL
                (if($t_tugas_peserta.status = 0, 'warning',
                    if($t_tugas_peserta.status = 1, 'primary',
                        if($t_tugas_peserta.status = 2, 'success',
                            if($t_tugas_peserta.id is null, 'dark', 'danger')))))
        SQL;
        $query["{$c_status_class}_alias"] = $c_status_class;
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
            $c_nilai,
            $c_waktu_str,
            $c_status_str,
            $c_status_class,
            $c_status,
            $c_tugas_peserta_id
        ];

        $to_db_raw = array_map(function ($a) use ($sraa) {
            return DB::raw($sraa($a));
        }, $model_filter);
        // ========================================================================================================


        // Select =====================================================================================================
        $model = ModelPeserta::select(array_merge([
            DB::raw("$table.id as peserta_id, $table.nama"),
        ], $to_db_raw));
        $model
            ->join($t_latsar_peserta, "$t_latsar_peserta.peserta_id", "=", "$table.id")
            ->leftJoin($t_tugas_peserta, "$t_tugas_peserta.peserta_id", "=", "$table.id")
            ->where("$t_latsar_peserta.latsar_id", $latsar_id)
            ->where("$t_tugas_peserta.kegiatan_id", $tugas->id);

        // Filter =====================================================================================================

        // filter check
        $f_c = function (string $param) use ($request): mixed {
            $filter = $request->filter;
            return isset($filter[$param]) ? $filter[$param] : false;
        };

        // filter ini menurut data model filter
        $f = [];

        // loop filter
        foreach ($f as $v) {
            if ($f_c($v) !== false) {
                $model->whereRaw("{$query[$v]}='{$f_c($v)}'");
            }
        }

        // filter custom
        $filters = [];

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
            $static = new ModelPeserta();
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
}
