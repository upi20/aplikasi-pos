<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class MethodologyItem extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'urutan',
        'nama',
        'methodology_id',
    ];

    protected $primaryKey = 'id';
    protected $table = 'home_methodology_item';
    const tableName = 'home_methodology_item';

    public function methodology()
    {
        return $this->belongsTo(Methodology::class, 'methodology_id', 'id');
    }
}
