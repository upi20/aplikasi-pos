<?php

namespace App\Services\Pos;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Report query builder for POS module.
 *
 * All monetary aggregates come from invoices/invoice_items (snapshot).
 * Only PAID invoices are included by default; CANCELLED excluded.
 */
class ReportService
{
    // =========================================================================
    // PERIOD HELPERS
    // =========================================================================

    /**
     * Resolve start/end datetime from period parameters.
     *
     * @return array{0: Carbon, 1: Carbon, 2: string}  [start, end, label]
     */
    public static function resolvePeriod(string $type, ?string $date = null, ?int $year = null, ?int $month = null, ?int $week = null): array
    {
        $tz = config('app.timezone', 'Asia/Jakarta');

        return match ($type) {
            'daily'   => self::resolveDaily($date, $tz),
            'weekly'  => self::resolveWeekly($year, $week, $tz),
            'monthly' => self::resolveMonthly($year, $month, $tz),
            default   => self::resolveDaily(now($tz)->toDateString(), $tz),
        };
    }

    private static function resolveDaily(string $date, string $tz): array
    {
        $d = Carbon::parse($date, $tz)->startOfDay();
        return [$d->copy(), $d->copy()->endOfDay(), $d->translatedFormat('d F Y')];
    }

    private static function resolveWeekly(int $year, int $week, string $tz): array
    {
        $start = Carbon::now($tz)->setISODate($year, $week)->startOfWeek(Carbon::MONDAY);
        $end   = $start->copy()->endOfWeek(Carbon::SUNDAY)->endOfDay();
        $label = "Minggu ke-{$week}, {$year} ({$start->format('d M')} – {$end->format('d M Y')})";
        return [$start, $end, $label];
    }

    private static function resolveMonthly(int $year, int $month, string $tz): array
    {
        $start = Carbon::create($year, $month, 1, 0, 0, 0, $tz)->startOfMonth();
        $end   = $start->copy()->endOfMonth()->endOfDay();
        $label = $start->translatedFormat('F Y');
        return [$start, $end, $label];
    }

    // =========================================================================
    // 1) SALES SUMMARY  (Penjualan Ringkas)
    // =========================================================================

    /**
     * @return array{period_label: string, invoice_count: int, item_qty_sum: float, gross_sales: float,
     *               discount_total: float, tax_total: float, net_sales: float, avg_basket: float}
     */
    public static function salesSummary(string $type, ?string $date = null, ?int $year = null, ?int $month = null, ?int $week = null): array
    {
        [$start, $end, $label] = self::resolvePeriod($type, $date, $year, $month, $week);

        $row = DB::table('pos_invoices')
            ->where('status', 'PAID')
            ->whereBetween('issued_at', [$start, $end])
            ->selectRaw('
                COUNT(*)                           AS invoice_count,
                COALESCE(SUM(subtotal_amount), 0)  AS gross_sales,
                COALESCE(SUM(discount_amount), 0)  AS discount_total,
                COALESCE(SUM(tax_amount), 0)       AS tax_total,
                COALESCE(SUM(total_amount), 0)     AS net_sales
            ')
            ->first();

        // Sum item qty from invoice_items
        $itemQty = DB::table('pos_invoice_items')
            ->join('pos_invoices', 'pos_invoices.id', '=', 'pos_invoice_items.invoice_id')
            ->where('pos_invoices.status', 'PAID')
            ->whereBetween('pos_invoices.issued_at', [$start, $end])
            ->sum('pos_invoice_items.qty');

        $invoiceCount = (int) $row->invoice_count;

        return [
            'period_label'  => $label,
            'invoice_count' => $invoiceCount,
            'item_qty_sum'  => (float) $itemQty,
            'gross_sales'   => (float) $row->gross_sales,
            'discount_total' => (float) $row->discount_total,
            'tax_total'     => (float) $row->tax_total,
            'net_sales'     => (float) $row->net_sales,
            'avg_basket'    => $invoiceCount > 0 ? round((float) $row->net_sales / $invoiceCount, 2) : 0,
        ];
    }

    // =========================================================================
    // 2) SALES DETAIL  (Penjualan Detail — DataTables server-side)
    // =========================================================================

    public static function salesDetailDatatable(\Illuminate\Http\Request $request): mixed
    {
        $query = DB::table('pos_invoices AS i')
            ->leftJoin('users AS u', 'u.id', '=', 'i.cashier_user_id')
            ->leftJoin('pos_customers AS c', 'c.id', '=', 'i.customer_id')
            ->leftJoin('pos_clients AS cl', 'cl.id', '=', 'i.client_id')
            ->select([
                'i.id',
                'i.invoice_no',
                'i.issued_at',
                'i.status',
                'i.payment_method',
                'i.subtotal_amount',
                'i.discount_amount',
                'i.tax_amount',
                'i.total_amount',
                DB::raw("IFNULL(u.name, '-') AS cashier_name"),
                DB::raw("IFNULL(c.name, 'Walk-in') AS customer_name"),
                DB::raw("IFNULL(cl.name, '-') AS client_name"),
                DB::raw("DATE_FORMAT(i.issued_at, '%d-%b-%Y %H:%i') AS issued_at_fmt"),
            ]);

        // Exclude cancelled by default unless filter explicitly includes it
        $statusFilter = $request->input('filter.status');
        if ($statusFilter) {
            $query->where('i.status', $statusFilter);
        } else {
            $query->where('i.status', '!=', 'CANCELLED');
        }

        // Period filters
        if ($from = $request->input('filter.issued_at.from')) {
            $query->whereDate('i.issued_at', '>=', $from);
        }
        if ($to = $request->input('filter.issued_at.to')) {
            $query->whereDate('i.issued_at', '<=', $to);
        }

        // Cashier filter
        if ($cashier = $request->input('filter.cashier_user_id')) {
            $query->where('i.cashier_user_id', $cashier);
        }

        // Payment method filter
        if ($pm = $request->input('filter.payment_method')) {
            $query->where('i.payment_method', $pm);
        }

        // Customer filter
        if ($customerId = $request->input('filter.customer_id')) {
            $query->where('i.customer_id', $customerId);
        }

        return datatables()->of($query)
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * Return aggregate totals for the sales-detail report (same filters).
     */
    public static function salesDetailTotals(\Illuminate\Http\Request $request): array
    {
        $query = DB::table('pos_invoices AS i');

        // Exclude cancelled by default unless filter explicitly includes it
        $statusFilter = $request->input('filter.status');
        if ($statusFilter) {
            $query->where('i.status', $statusFilter);
        } else {
            $query->where('i.status', '!=', 'CANCELLED');
        }

        // Period filters
        if ($from = $request->input('filter.issued_at.from')) {
            $query->whereDate('i.issued_at', '>=', $from);
        }
        if ($to = $request->input('filter.issued_at.to')) {
            $query->whereDate('i.issued_at', '<=', $to);
        }

        // Cashier filter
        if ($cashier = $request->input('filter.cashier_user_id')) {
            $query->where('i.cashier_user_id', $cashier);
        }

        // Payment method filter
        if ($pm = $request->input('filter.payment_method')) {
            $query->where('i.payment_method', $pm);
        }

        // Customer filter
        if ($customerId = $request->input('filter.customer_id')) {
            $query->where('i.customer_id', $customerId);
        }

        $row = $query->selectRaw('
            COALESCE(SUM(i.subtotal_amount), 0) AS subtotal,
            COALESCE(SUM(i.discount_amount), 0) AS discount,
            COALESCE(SUM(i.tax_amount), 0)      AS tax,
            COALESCE(SUM(i.total_amount), 0)     AS total
        ')->first();

        return [
            'subtotal' => (float) $row->subtotal,
            'discount' => (float) $row->discount,
            'tax'      => (float) $row->tax,
            'total'    => (float) $row->total,
        ];
    }

    // =========================================================================
    // 3) TOP ITEMS  (Produk Terlaris)
    // =========================================================================

    /**
     * @return \Illuminate\Support\Collection  Collection of objects with product_sku, product_name, qty_sold, revenue
     */
    public static function topItems(string $type, ?string $date = null, ?int $year = null, ?int $month = null, ?int $week = null, int $limit = 20): \Illuminate\Support\Collection
    {
        [$start, $end] = self::resolvePeriod($type, $date, $year, $month, $week);

        return DB::table('pos_invoice_items AS ii')
            ->join('pos_invoices AS i', 'i.id', '=', 'ii.invoice_id')
            ->where('i.status', 'PAID')
            ->whereBetween('i.issued_at', [$start, $end])
            ->groupBy('ii.product_id', 'ii.product_sku_snapshot', 'ii.product_name_snapshot')
            ->select([
                'ii.product_id',
                'ii.product_sku_snapshot AS product_sku',
                'ii.product_name_snapshot AS product_name',
                DB::raw('SUM(ii.qty) AS qty_sold'),
                DB::raw('SUM(ii.line_total) AS revenue'),
            ])
            ->orderByDesc('qty_sold')
            ->limit($limit)
            ->get();
    }

    // =========================================================================
    // 4) STOCK ON HAND
    // =========================================================================

    public static function stockOnHandDatatable(\Illuminate\Http\Request $request): mixed
    {
        $query = DB::table('pos_products AS p')
            ->leftJoin('pos_categories AS cat', 'cat.id', '=', 'p.category_id')
            ->select([
                'p.id',
                'p.sku',
                'p.name',
                DB::raw("IFNULL(cat.name, '-') AS category_name"),
                'p.unit',
                'p.stock_on_hand',
                'p.cost_price',
                'p.sell_price',
                DB::raw('COALESCE(p.stock_on_hand * p.cost_price, 0) AS stock_value_cost'),
                DB::raw('COALESCE(p.stock_on_hand * p.sell_price, 0) AS stock_value_sell'),
                DB::raw("IF(p.is_active, 'Aktif', 'Non-aktif') AS status_label"),
            ]);

        // Filter category
        if ($cat = $request->input('filter.category_id')) {
            $query->where('p.category_id', $cat);
        }

        // Filter active
        $active = $request->input('filter.is_active');
        if ($active !== null && $active !== '') {
            $query->where('p.is_active', $active);
        }

        // Filter low stock
        if ($request->input('filter.low_stock')) {
            $query->where('p.stock_on_hand', '<=', 5)->where('p.stock_on_hand', '>=', 0);
        }

        return datatables()->of($query)
            ->addIndexColumn()
            ->make(true);
    }

    // =========================================================================
    // 5) STOCK ADJUSTMENT & OPNAME SUMMARY
    // =========================================================================

    public static function stockAdjustmentSummaryDatatable(\Illuminate\Http\Request $request): mixed
    {
        // Union adjustments (SUBMITTED) and opnames (APPROVED) into one view
        $adjustments = DB::table('pos_stock_adjustments AS sa')
            ->join('pos_stock_adjustment_items AS sai', 'sai.stock_adjustment_id', '=', 'sa.id')
            ->leftJoin('users AS u', 'u.id', '=', 'sa.created_by_user_id')
            ->where('sa.status', 'SUBMITTED')
            ->groupBy('sa.id', 'sa.adjustment_no', 'sa.reason', 'sa.submitted_at', 'u.name')
            ->select([
                DB::raw("'ADJUSTMENT' AS doc_type"),
                'sa.id AS doc_id',
                'sa.adjustment_no AS doc_no',
                'sa.reason',
                'sa.submitted_at AS finalized_at',
                DB::raw("NULL AS approved_by_name"),
                DB::raw("IFNULL(u.name, '-') AS created_by_name"),
                DB::raw('COUNT(sai.id) AS item_count'),
                DB::raw('SUM(ABS(sai.qty_change)) AS total_abs_qty'),
            ]);

        $opnames = DB::table('pos_stock_opnames AS so')
            ->join('pos_stock_opname_items AS soi', 'soi.stock_opname_id', '=', 'so.id')
            ->leftJoin('users AS u1', 'u1.id', '=', 'so.created_by_user_id')
            ->leftJoin('users AS u2', 'u2.id', '=', 'so.approved_by_user_id')
            ->where('so.status', 'APPROVED')
            ->groupBy('so.id', 'so.opname_no', 'so.approved_at', 'u1.name', 'u2.name')
            ->select([
                DB::raw("'OPNAME' AS doc_type"),
                'so.id AS doc_id',
                'so.opname_no AS doc_no',
                DB::raw("'Stok Opname' AS reason"),
                'so.approved_at AS finalized_at',
                DB::raw("IFNULL(u2.name, '-') AS approved_by_name"),
                DB::raw("IFNULL(u1.name, '-') AS created_by_name"),
                DB::raw('COUNT(soi.id) AS item_count'),
                DB::raw('SUM(ABS(soi.diff_qty)) AS total_abs_qty'),
            ]);

        // Period filter
        $from = $request->input('filter.finalized_at.from');
        $to   = $request->input('filter.finalized_at.to');
        if ($from) {
            $adjustments->whereDate('sa.submitted_at', '>=', $from);
            $opnames->whereDate('so.approved_at', '>=', $from);
        }
        if ($to) {
            $adjustments->whereDate('sa.submitted_at', '<=', $to);
            $opnames->whereDate('so.approved_at', '<=', $to);
        }

        // Doc type filter
        $docType = $request->input('filter.doc_type');
        if ($docType === 'ADJUSTMENT') {
            $union = $adjustments;
        } elseif ($docType === 'OPNAME') {
            $union = $opnames;
        } else {
            $union = $adjustments->unionAll($opnames);
        }

        // Wrap in a subquery for DataTables
        $query = DB::table(DB::raw("({$union->toSql()}) AS combined"))
            ->mergeBindings($union instanceof \Illuminate\Database\Query\Builder ? $union : $union->getQuery());

        return datatables()->of($query)
            ->addIndexColumn()
            ->make(true);
    }
}
