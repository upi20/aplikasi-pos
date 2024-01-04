<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ToolsItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'tools_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'product_tools_item';
    const tableName = 'product_tools_item';

    public function tools()
    {
        return $this->belongsTo(Tools::class, 'tools_id', 'id');
    }
}
