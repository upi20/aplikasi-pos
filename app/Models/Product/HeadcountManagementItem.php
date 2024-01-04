<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class HeadcountManagementItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'hc_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'product_hc_item';
    const tableName = 'product_hc_item';

    public function hc()
    {
        return $this->belongsTo(HeadcountManagement::class, 'hc_id', 'id');
    }
}
