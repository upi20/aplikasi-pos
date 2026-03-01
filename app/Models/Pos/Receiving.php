<?php

namespace App\Models\Pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class Receiving extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'receiving_no',
        'supplier_id',
        'status',
        'received_at',
        'created_by_user_id',
        'notes',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_receivings';
    const tableName = 'pos_receivings';

    protected $casts = [
        'received_at' => 'datetime',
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
        return $this->hasMany(ReceivingItem::class, 'receiving_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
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
     * Generate receiving_no after creation.
     * Format: RCV-YYYYMMDD-XXXXXX
     */
    public function generateReceivingNo(): void
    {
        $this->update([
            'receiving_no' => 'RCV-' . now()->format('Ymd') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT),
        ]);
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;
        $t_supplier = Supplier::tableName;

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('received_at', '%d-%b-%Y', 'received_at_fmt');
        $dt->addDateColumn('created_at', '%d-%b-%Y %H:%i', 'created_at_fmt');

        // Status class
        $dt->addRawColumn('status_class', "(CASE
            WHEN $table.status = 'DRAFT' THEN 'warning'
            WHEN $table.status = 'SUBMITTED' THEN 'success'
            ELSE 'danger' END)");

        // Item count
        $dt->addRawColumn('item_count', "(SELECT COUNT(*) FROM pos_receiving_items WHERE receiving_id = $table.id)");

        // Total qty
        $dt->addRawColumn('total_qty', "(SELECT IFNULL(SUM(qty), 0) FROM pos_receiving_items WHERE receiving_id = $table.id)");

        // Supplier name
        $dt->addAliasColumn('supplier_name', "IFNULL($t_supplier.name, '-')");

        // Creator
        $dt->addAliasColumn('creator_name', "IFNULL(users.name, '-')");

        // Build select
        $model = $dt->buildSelect();

        // Joins
        $model->leftJoin($t_supplier, "$t_supplier.id", '=', "$table.supplier_id");
        $model->leftJoin('users', 'users.id', '=', "$table.created_by_user_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['status', 'supplier_id']);
        $dt->applyRangeFilter($model, $request, 'created_at');

        return $dt->buildDatatable($model);
    }
}
