<?php

namespace App\Models\Pos;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use LutfiNur\QueryBuilder\Traits\HasDatatableQuery;

class Invoice extends Model
{
    use HasDatatableQuery;

    protected $fillable = [
        'invoice_no',
        'issued_at',
        'status',
        'customer_id',
        'client_id',
        'cashier_user_id',
        'payment_method',
        'due_date',
        'subtotal_amount',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'paid_amount',
        'notes',
        'cancelled_at',
        'cancelled_by',
        'cancel_reason',
    ];

    protected $primaryKey = 'id';
    protected $table = 'pos_invoices';
    const tableName = 'pos_invoices';

    protected $casts = [
        'issued_at' => 'datetime',
        'due_date' => 'date',
        'cancelled_at' => 'datetime',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    // Status constants
    const STATUS_PAID = 'PAID';
    const STATUS_UNPAID = 'UNPAID';
    const STATUS_CANCELLED = 'CANCELLED';

    // Payment method constants
    const PAY_CASH = 'CASH';
    const PAY_TRANSFER = 'TRANSFER';
    const PAY_QR = 'QR';
    const PAY_CARD = 'CARD';
    const PAY_TEMPO = 'TEMPO';

    // =========================================================================
    // RELATIONS
    // =========================================================================

    public function items()
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function client()
    {
        return $this->belongsTo(PosClient::class, 'client_id', 'id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_user_id', 'id');
    }

    public function cancelledByUser()
    {
        return $this->belongsTo(User::class, 'cancelled_by', 'id');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeUnpaid($query)
    {
        return $query->where('status', self::STATUS_UNPAID);
    }

    public function scopeNotCancelled($query)
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isUnpaid(): bool
    {
        return $this->status === self::STATUS_UNPAID;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public static function paymentMethods(): array
    {
        return [
            self::PAY_CASH,
            self::PAY_TRANSFER,
            self::PAY_QR,
            self::PAY_CARD,
            self::PAY_TEMPO,
        ];
    }

    public static function statuses(): array
    {
        return [
            self::STATUS_PAID,
            self::STATUS_UNPAID,
            self::STATUS_CANCELLED,
        ];
    }

    // =========================================================================
    // DATATABLE
    // =========================================================================

    public static function datatable(Request $request): mixed
    {
        $table = static::tableName;
        $t_customer = Customer::tableName;
        $t_client = PosClient::tableName;

        $dt = static::dtBuilder($table);

        // Kolom tanggal
        $dt->addDateColumn('issued_at', '%d-%b-%Y %H:%i', 'issued_at_fmt');
        $dt->addDateColumn('due_date', '%d-%b-%Y', 'due_date_fmt');
        $dt->addDateColumn('created_at', '%d-%b-%Y', 'created');
        $dt->addDateColumn('cancelled_at', '%d-%b-%Y %H:%i', 'cancelled_at_fmt');

        // Status
        $condition_paid = "$table.status = 'PAID'";
        $condition_unpaid = "$table.status = 'UNPAID'";
        $dt->addRawColumn('status_class', "(CASE WHEN $table.status = 'PAID' THEN 'success' WHEN $table.status = 'UNPAID' THEN 'warning' ELSE 'danger' END)");

        // Format harga
        $dt->addRawColumn('subtotal_fmt', "FORMAT($table.subtotal_amount, 0)");
        $dt->addRawColumn('discount_fmt', "FORMAT($table.discount_amount, 0)");
        $dt->addRawColumn('tax_fmt', "FORMAT($table.tax_amount, 0)");
        $dt->addRawColumn('total_fmt', "FORMAT($table.total_amount, 0)");

        // Kolom dari join
        $dt->addAliasColumn('customer_name', "IFNULL($t_customer.name, 'Walk-in')");
        $dt->addAliasColumn('client_name', "IFNULL($t_client.name, '-')");
        $dt->addAliasColumn('cashier_name', "users.name");

        // Build select
        $model = $dt->buildSelect();

        // Joins
        $model->leftJoin($t_customer, "$t_customer.id", '=', "$table.customer_id");
        $model->leftJoin($t_client, "$t_client.id", '=', "$table.client_id");
        $model->leftJoin('users', 'users.id', '=', "$table.cashier_user_id");

        // Filter
        $dt->applyExactFilters($model, $request, ['status', 'payment_method', 'customer_id', 'client_id']);
        $dt->applyRangeFilter($model, $request, 'issued_at');

        return $dt->buildDatatable($model);
    }
}
