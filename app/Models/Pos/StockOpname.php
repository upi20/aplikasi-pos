<?php

namespace App\Models\Pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class StockOpname extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'opname_no',
        'status',
        'counted_at',
        'submitted_at',
        'approved_at',
        'created_by_user_id',
        'approved_by_user_id',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_stock_opnames';
    const tableName = 'pos_stock_opnames';

    protected $casts = [
        'counted_at'   => 'date',
        'submitted_at' => 'datetime',
        'approved_at'  => 'datetime',
    ];

    // Status constants
    const STATUS_DRAFT     = 'DRAFT';
    const STATUS_SUBMITTED = 'SUBMITTED';
    const STATUS_APPROVED  = 'APPROVED';
    const STATUS_CANCELLED = 'CANCELLED';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function items()
    {
        return $this->hasMany(StockOpnameItem::class, 'stock_opname_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id', 'id');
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

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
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

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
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
            self::STATUS_APPROVED,
            self::STATUS_CANCELLED,
        ];
    }

    /**
     * Generate opname_no after creation.
     * Format: OPN-YYYYMMDD-XXXXXX
     */
    public function generateOpnameNo(): void
    {
        $this->update([
            'opname_no' => 'OPN-' . now()->format('Ymd') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT),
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
        $dt->addDateColumn('counted_at', '%d-%b-%Y', 'counted_at_fmt');
        $dt->addDateColumn('submitted_at', '%d-%b-%Y %H:%i', 'submitted_at_fmt');
        $dt->addDateColumn('approved_at', '%d-%b-%Y %H:%i', 'approved_at_fmt');
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');

        // Status class
        $dt->addRawColumn('status_class', "(CASE
            WHEN $table.status = 'DRAFT' THEN 'warning'
            WHEN $table.status = 'SUBMITTED' THEN 'info'
            WHEN $table.status = 'APPROVED' THEN 'success'
            ELSE 'danger' END)");

        // Item count
        $dt->addRawColumn('item_count', "(SELECT COUNT(*) FROM pos_stock_opname_items WHERE stock_opname_id = $table.id)");

        // Kolom dari join
        $dt->addAliasColumn('creator_name', "IFNULL(creator.name, '-')");
        $dt->addAliasColumn('approver_name', "IFNULL(approver.name, '-')");

        // Build select
        $model = $dt->buildSelect();

        // Joins
        $model->leftJoin('users as creator', 'creator.id', '=', "$table.created_by_user_id");
        $model->leftJoin('users as approver', 'approver.id', '=', "$table.approved_by_user_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['status']);
        $dt->applyRangeFilter($model, $request, 'counted_at');

        return $dt->buildDatatable($model);
    }
}
