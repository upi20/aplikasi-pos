<?php

namespace App\Models\Pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class StockAdjustment extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'adjustment_no',
        'status',
        'reason',
        'submitted_at',
        'created_by_user_id',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_stock_adjustments';
    const tableName = 'pos_stock_adjustments';

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // Status constants
    const STATUS_DRAFT     = 'DRAFT';
    const STATUS_SUBMITTED = 'SUBMITTED';
    const STATUS_CANCELLED = 'CANCELLED';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function items()
    {
        return $this->hasMany(StockAdjustmentItem::class, 'stock_adjustment_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isSubmitted(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_SUBMITTED,
            self::STATUS_CANCELLED,
        ];
    }

    /**
     * Generate adjustment_no after creation.
     * Format: ADJ-YYYYMMDD-XXXXXX
     */
    public function generateAdjustmentNo(): void
    {
        $this->update([
            'adjustment_no' => 'ADJ-' . now()->format('Ymd') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT),
        ]);
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('submitted_at', '%d-%b-%Y %H:%i', 'submitted_at_fmt');
        $dt->addDateColumn('created_at', '%d-%b-%Y %H:%i', 'created_at_fmt');

        // Status class
        $dt->addRawColumn('status_class', "(CASE
            WHEN $table.status = 'DRAFT' THEN 'warning'
            WHEN $table.status = 'SUBMITTED' THEN 'success'
            ELSE 'danger' END)");

        // Item count
        $dt->addRawColumn('item_count', "(SELECT COUNT(*) FROM pos_stock_adjustment_items WHERE stock_adjustment_id = $table.id)");

        // Kolom dari join
        $dt->addAliasColumn('creator_name', "IFNULL(users.name, '-')");

        // Build select
        $model = $dt->buildSelect();

        // Joins
        $model->leftJoin('users', 'users.id', '=', "$table.created_by_user_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['status']);
        $dt->applyRangeFilter($model, $request, 'created_at');

        return $dt->buildDatatable($model);
    }
}
