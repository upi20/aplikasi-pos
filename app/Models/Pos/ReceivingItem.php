<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;

class ReceivingItem extends Model
{
    protected $fillable = [
        'receiving_id',
        'product_id',
        'qty',
        'cost_price',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_receiving_items';
    const tableName = 'pos_receiving_items';

    protected $casts = [
        'qty'        => 'integer',
        'cost_price' => 'decimal:2',
    ];

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function receiving()
    {
        return $this->belongsTo(Receiving::class, 'receiving_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
