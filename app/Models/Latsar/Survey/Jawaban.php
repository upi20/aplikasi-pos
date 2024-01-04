<?php

namespace App\Models\Latsar\Survey;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Jawaban extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'pertanyaan_id',
        'peserta_id',
        // 'peserta_kegiatan_id',
        'jawaban',
        'jawaban_esay',
    ];

    protected $primaryKey = 'id';
    protected $table = 'latsar_survey_peserta_jawaban';
    const tableName = 'latsar_survey_peserta_jawaban';
    const image_folder = '/upload/latsar/survey/peserta';
    const image_default = 'upload/latsar/survey/peserta/default.jpg';
}
