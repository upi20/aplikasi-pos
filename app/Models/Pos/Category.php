<?php

namespace App\Models\Pos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class Category extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_categories';
    const tableName = 'pos_categories';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');
        $dt->addDateColumn('created_at', '%W, %d %M %Y %H:%i:%s', 'created_str');
        $dt->addDateColumn('updated_at', '%d-%b-%Y', 'updated');
        $dt->addDateColumn('updated_at', '%W, %d %M %Y %H:%i:%s', 'updated_str');

        // Kolom boolean
        $dt->addBoolColumn('is_active', 'Aktif', 'Non-Aktif', 'success', 'danger');

        // Build select
        $model = $dt->buildSelect();

        // Filter
        $dt->applyExactFilters($model, $request, ['is_active']);

        return $dt->buildDatatable($model);
    }
}
