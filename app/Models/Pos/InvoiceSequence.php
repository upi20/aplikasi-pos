<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;

class InvoiceSequence extends Model
{
    protected $fillable = [
        'year_month',
        'last_number',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_invoice_sequences';
    const tableName = 'pos_invoice_sequences';
}
