<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'product_id',
        'product_sku_snapshot',
        'product_name_snapshot',
        'unit_price_snapshot',
        'qty',
        'discount_amount',
        'line_total',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_invoice_items';
    const tableName = 'pos_invoice_items';

    protected $casts = [
        'unit_price_snapshot' => 'decimal:2',
        'qty' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
