<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class Product extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'sku',
        'name',
        'category_id',
        'unit',
        'sell_price',
        'cost_price',
        'stock_on_hand',
        'is_active',
        'description',
        'foto',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_products';
    const tableName = 'pos_products';
    const image_folder = '/upload/pos/products';
    const image_default = 'upload/pos/products/default.png';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class, 'product_id', 'id');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'product_id', 'id');
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Cek apakah stok cukup untuk qty tertentu.
     */
    public function hasStock(float $qty): bool
    {
        return $this->stock_on_hand >= $qty;
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;
        $t_category = Category::tableName;

        $base_url = url(str_replace('./', '', static::image_folder)) . '/';
        $default = url(static::image_default);

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');
        $dt->addDateColumn('created_at', '%W, %d %M %Y %H:%i:%s', 'created_str');
        $dt->addDateColumn('updated_at', '%d-%b-%Y', 'updated');
        $dt->addDateColumn('updated_at', '%W, %d %M %Y %H:%i:%s', 'updated_str');

        // Kolom file
        $dt->addFileColumn('foto_link', $base_url, "$table.foto", $default);

        // Kolom boolean
        $dt->addBoolColumn('is_active', 'Aktif', 'Non-Aktif', 'success', 'danger');

        // Kolom dari join (kategori)
        $dt->addAliasColumn('category_name', "$t_category.name");

        // Format harga
        $dt->addRawColumn('sell_price_fmt', "FORMAT($table.sell_price, 0)");
        $dt->addRawColumn('cost_price_fmt', "IFNULL(FORMAT($table.cost_price, 0), '-')");
        $dt->addRawColumn('stock_on_hand_fmt', "FORMAT($table.stock_on_hand, 0)");

        // Build select
        $model = $dt->buildSelect();

        // Join kategori
        $model->leftJoin($t_category, "$t_category.id", '=', "$table.category_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['is_active', 'category_id']);

        return $dt->buildDatatable($model);
    }
}
