<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ServiceItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'service_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'home_service_item';
    const tableName = 'home_service_item';

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }
}
