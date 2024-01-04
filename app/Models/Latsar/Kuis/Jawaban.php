<?php

namespace App\Models\Latsar\Kuis;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Jawaban extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'soal_id',
        'peserta_id',
        'peserta_kegiatan_id',
        'jawaban',
        'jawaban_benar',
        'nilai_benar',
        'nilai_salah',
        'nilai_jml',
        'benar',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_kuis_peserta_jawaban';
    const tableName = 'latsar_kuis_peserta_jawaban';
    const image_folder = '/upload/latsar/kuis/peserta';
    const image_default = 'upload/latsar/kuis/peserta/default.jpg';
}
