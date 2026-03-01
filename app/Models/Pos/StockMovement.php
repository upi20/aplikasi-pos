<?php

namespace App\Models\Pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class StockMovement extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'product_id',
        'ref_type',
        'ref_id',
        'movement_type',
        'qty_change',
        'occurred_at',
        'created_by_user_id',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_stock_movements';
    const tableName = 'pos_stock_movements';

    protected $casts = [
        'occurred_at' => 'datetime',
        'qty_change' => 'integer',
    ];

    // Movement type constants
    const TYPE_SALE = 'SALE';
    const TYPE_SALE_VOID = 'SALE_VOID';
    const TYPE_ADJUSTMENT = 'ADJUSTMENT';
    const TYPE_STOCK_OPNAME = 'STOCK_OPNAME';
    const TYPE_INITIAL = 'INITIAL';
    const TYPE_RECEIVING = 'RECEIVING';

    // Ref type constants
    const REF_INVOICE = 'INVOICE';
    const REF_STOCK_OPNAME = 'STOCK_OPNAME';
    const REF_ADJUSTMENT = 'ADJUSTMENT';
    const REF_RECEIVING = 'RECEIVING';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;
        $t_product = Product::tableName;

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('occurred_at', '%d-%b-%Y %H:%i', 'occurred_at_fmt');
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');

        // Format qty_change
        $dt->addRawColumn('qty_change_fmt', "FORMAT($table.qty_change, 2)");

        // Kolom dari join (produk)
        $dt->addAliasColumn('product_sku', "$t_product.sku");
        $dt->addAliasColumn('product_name', "$t_product.name");

        // Actor
        $dt->addAliasColumn('actor_name', "IFNULL(users.name, '-')");

        // Build select
        $model = $dt->buildSelect();

        // Joins
        $model->leftJoin($t_product, "$t_product.id", '=', "$table.product_id");
        $model->leftJoin('users', 'users.id', '=', "$table.created_by_user_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['movement_type', 'product_id']);
        $dt->applyRangeFilter($model, $request, 'occurred_at');

        return $dt->buildDatatable($model);
    }
}
