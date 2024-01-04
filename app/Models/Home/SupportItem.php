<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class SupportItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'support_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'home_support_item';
    const tableName = 'home_support_item';

    public function support()
    {
        return $this->belongsTo(Support::class, 'support_id', 'id');
    }
}
