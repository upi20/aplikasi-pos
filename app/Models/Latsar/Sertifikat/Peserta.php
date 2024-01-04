<?php

namespace App\Models\Latsar\Sertifikat;

use App\Models\Latsar\Absensi\Kegiatan;
use App\Models\Latsar\Absensi\Peserta as AbsensiPeserta;
use App\Models\Latsar\Sertifikat\Sertifikat as LatsarSertifikat;
use App\Models\Peserta as ModelsPeserta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class Peserta extends Model
{
    use HasFactory, Loggable;
    protected $fillable = [
        'sertifikat_id',
        'peserta_id',
        'key',
        'nama',
        'tanggal',
        'status',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_sertifikat_peserta';
    const tableName = 'latsar_sertifikat_peserta';
    const image_folder = '/upload/latsar/sertifikat';
    const image_default = '/upload/latsar/sertifikat/default.png';

    public function peserta()
    {
        return $this->belongsTo(ModelsPeserta::class, 'peserta_id', 'id');
    }

    public function latsar()
    {
        $this->hasOne(LatsarSertifikat::class, 'sertifikat_id', 'id');
    }

    public function sertifikat()
    {
        return $this->belongsTo(Sertifikat::class, 'sertifikat_id', 'id');
    }

    public function nilais()
    {
        return $this->hasMany(PesertaNilai::class, 'sertifikat_peserta_id', 'id');
    }

    public function nilai()
    {
        $t_absensi = Kegiatan::tableName;
        $t_modul = Modul::tableName;
        $id = $this->attributes['id'];
        $peserta_id = $this->attributes['peserta_id'];
        $sertifikat = $this->sertifikat;
        $peserta = $this->peserta;

        $moduls = Modul::selectRaw("$t_modul.*")->where('sertifikat_id', $sertifikat->id)
            ->leftJoin($t_absensi, "$t_absensi.id", '=', "$t_modul.absensi_id")
            ->orderBy("$t_absensi.tanggal")->get();

        $sertifikat->tanggal_str = carbon_parse($sertifikat->tanggal, 'd F Y');

        // ambil absensi
        $nilais = [];
        $total_jpl = 0;
        foreach ($moduls as $modul) {
            $cek = AbsensiPeserta::where('peserta_id', $peserta_id)->where('kegiatan_id', $modul->absensi_id)->count();
            $hadir = $cek > 0;
            $modul->hadir = $hadir;
            $modul->details;
            $nilais[] = $modul;
            $total_jpl += ($hadir ? $modul->nilai_jpl : 0);
        }
    }

    public static function makeKey(): string
    {
        $loop = true;
        $result = '';
        while ($loop) {
            $result = Str::random(16);
            $result = str_replace('$', '', $result);
            $result = str_replace('&', '', $result);
            $result = str_replace('/', '', $result);

            $cek = static::where('key', $result)->count();
            if ($cek <= 0) $loop = false;
        }
        return $result;
    }

    public static function download(Peserta $peserta)
    {
        $data = $peserta->forSertifikat();
        $sertifikat = $peserta->sertifikat;
        $key = $peserta->key;
        $route = url("latsar/sertifikat/peserta/{$key}");
        $path = storage_path("sertifikat/qr/{$key}.png");

        $title = $data['peserta']->nama . " " . $sertifikat->nama;
        qrc_generate($route, save: true, save_path: $path);

        $data['qr_path'] = $path;
        $data['title'] = $title;
        $data['sertifikat'] = $sertifikat;
        $pdf = Pdf::loadView('pdf.latsar.sertifikat.peserta.v2', $data)->setPaper('a4', 'potrait');
        // return view('pdf.latsar.sertifikat.peserta.v2', $data);
        $name = "{$title}.pdf";
        $result = $pdf->download($name);

        delete_file($path);
        return $result;
    }

    public static function dataEdit(Peserta $peserta)
    {
        $edit = $peserta->peserta()->select(['id', 'nopeserta', 'nama'])->first();
        $t_modul = Modul::tableName;
        $t_absensi = Kegiatan::tableName;
        $headers = $peserta->sertifikat->moduls()->with(['details'])->selectRaw("$t_modul.*")->join($t_absensi, "$t_absensi.id", '=', "$t_modul.absensi_id")->orderBy("$t_absensi.tanggal")->get();
        $nilais = [];
        $total = 0;
        foreach ($headers as $header) {
            $found = null;
            foreach ($peserta->nilais ?? [] as $nilai) {
                if ($nilai->modul_id == $header->id) {
                    $found = $nilai;
                    $total += $nilai->nilai;
                }
            }
            $header->nilai = $found;
            $nilais[] = $header;
        }
        $id = $peserta->id;
        $peserta = $edit;
        return compact('id', 'peserta', 'nilais', 'total');
    }

    public function forSertifikat()
    {
        return static::dataEdit($this);
    }

    public static function insert_modul($sertifikat_id)
    {
        $sertifikat = Sertifikat::findOrFail($sertifikat_id);
        $nilais = $sertifikat->moduls;
        return compact('nilais');
    }
}
