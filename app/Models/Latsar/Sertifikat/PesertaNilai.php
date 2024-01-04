<?php

namespace App\Models\Latsar\Sertifikat;

use App\Models\Latsar\Absensi\Kegiatan;
use App\Models\Latsar\Absensi\Peserta;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Http\Request;

class PesertaNilai extends Model
{
    use HasFactory, Loggable;
    protected $fillable = [
        'modul_id',
        'sertifikat_peserta_id',
        'nilai',
        'catatan',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_sertifikat_peserta_nilai';
    const tableName = 'latsar_sertifikat_peserta_nilai';

    public function sertifikat_peserta()
    {
        return $this->belongsTo(Peserta::class, 'sertifikat_peserta_id', 'id');
    }

    public function modul()
    {
        return $this->belongsTo(Modul::class, 'modul_id', 'id');
    }

    public static function datatable(Request $request)
    {
        $sertifikat = Sertifikat::findOrFail($request->sertifikat_id);
        $headers = $sertifikat->moduls()->with(['absensi'])->get()->toArray();
        $pesertas = $sertifikat->pesertas()->with(['peserta' => function ($query) {
            $query->select(['id', 'nama', 'nopeserta']);
        }, 'nilais'])->get()->toArray();

        $body = [];
        foreach ($pesertas as $peserta) {
            $nilais = [];
            $total = 0;
            $total_str = '';
            foreach ($headers as $header) {
                $found = null;
                foreach ($peserta['nilais'] ?? [] as $nilai) {
                    if ($nilai['modul_id'] == $header['id']) {
                        $found = $nilai;
                        $total += $nilai['nilai'];
                        $total_str .= (($total_str == '' ? '' : ' + ') . $nilai['nilai']);
                    }
                }
                $nilais[] = $found;
            }

            $peserta['nilais'] = $nilais;
            $peserta['total'] = $total;
            $peserta['total_str'] = $total_str;
            $body[] = $peserta;
        }

        return compact('headers', 'body');
    }

    public static function insertNilaiByModul($modul, $sertifikat, $absensi)
    {
        foreach ($sertifikat->pesertas as $peserta) {
            $cek = Peserta::where('peserta_id', $peserta->peserta_id)->where('kegiatan_id', $absensi->id)->count();
            $hadir = $cek > 0;
            if ($hadir) {
                $nilai = new static();
                $nilai->modul_id = $modul->id;
                $nilai->sertifikat_peserta_id = $peserta->id;
                $nilai->nilai = $modul->nilai_jpl;
                $nilai->save();
            }
        }
    }

    public static function updateNilaiByModul($modul, $sertifikat, $nilai_lama)
    {
        foreach ($sertifikat->pesertas as $peserta) {
            $nilai = static::where('modul_id', $modul->id)->where('sertifikat_peserta_id', $peserta->id)->where('nilai', $nilai_lama)->first();

            if ($nilai != null) {
                $nilai->nilai = $modul->nilai_jpl;
                $nilai->save();
            }
        }
    }

    public static function sinkronSertifikatNilai()
    {
        $sertifikat_id = 5;
        $moduls = Modul::with(['sertifikat', 'absensi'])->where('sertifikat_id', $sertifikat_id)->get();
        foreach ($moduls as $modul) {
            static::insertNilaiByModul(
                $modul,
                $modul->sertifikat,
                $modul->absensi
            );
        }
    }
}
