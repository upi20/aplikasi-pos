<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;

class StockOpnameItem extends Model
{
    protected $fillable = [
        'stock_opname_id',
        'product_id',
        'system_qty_snapshot',
        'physical_qty',
        'diff_qty',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_stock_opname_items';
    const tableName = 'pos_stock_opname_items';

    protected $casts = [
        'system_qty_snapshot' => 'integer',
        'physical_qty'        => 'integer',
        'diff_qty'            => 'integer',
    ];

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class, 'stock_opname_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
