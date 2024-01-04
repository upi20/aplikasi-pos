<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class SolutionItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'solution_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'product_solution_item';
    const tableName = 'product_solution_item';

    public function solution()
    {
        return $this->belongsTo(Solution::class, 'solution_id', 'id');
    }
}
