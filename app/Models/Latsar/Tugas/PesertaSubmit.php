<?php

namespace App\Models\Latsar\Tugas;

use App\Models\Peserta as ModelsPeserta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class PesertaSubmit extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'tugas_id',
        'lampiran',
        'catatan',
        'waktu',
        'status',
        'status_catatan',
        'status_oleh',
        'status_waktu',
        'nilai_khusus',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_tugas_peserta_submit';
    const tableName = 'latsar_tugas_peserta_submit';
    const file_folder =  '/upload/latsar/tugas/submit';

    public function tugasPeserta()
    {
        return $this->belongsTo(Peserta::class, 'tugas_id', 'id');
    }

    public function statusClass()
    {
        $status = $this->attributes['status'];
        if ($status == 1) {
            return 'success';
        } else if ($status == 2) {
            return 'danger';
        } else {
            return 'primary';
        }
    }

    public function statusText()
    {
        $status = $this->attributes['status'];
        if ($status == 1) {
            return 'Diterima';
        } else if ($status == 2) {
            return 'Ditolak';
        } else {
            return 'Diserahkan';
        }
    }

    public function lampiranUrl()
    {
        $file = $this->attributes['lampiran'];
        return url(static::file_folder . '/' . ($file ?? ''));
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'status_oleh', 'id');
    }
}
