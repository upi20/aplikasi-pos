<?php

namespace App\Models\Survey;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class LatsarCounter extends Model
{
    use HasFactory, Loggable;
    protected $fillable = [
        'survey_id',
        'waktu',
        'ip',
    ];

    protected $primaryKey = 'id';
    protected $table = 'survey_latsar_counter';
    const tableName = 'survey_latsar_counter';
    const image_folder = '/upload/survey/latsar';
    const image_default = 'upload/survey/latsar/default.jpg';

    public function latsar()
    {
        return $this->belongsTo(Latsar::class, 'survey_id', 'id');
    }
}
