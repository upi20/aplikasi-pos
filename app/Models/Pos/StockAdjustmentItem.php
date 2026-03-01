<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;

class StockAdjustmentItem extends Model
{
    protected $fillable = [
        'stock_adjustment_id',
        'product_id',
        'qty_change',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_stock_adjustment_items';
    const tableName = 'pos_stock_adjustment_items';

    protected $casts = [
        'qty_change' => 'integer',
    ];

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function stockAdjustment()
    {
        return $this->belongsTo(StockAdjustment::class, 'stock_adjustment_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
