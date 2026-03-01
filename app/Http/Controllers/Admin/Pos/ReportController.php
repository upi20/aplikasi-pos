<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Category;
use App\Models\Pos\Invoice;
use App\Services\Pos\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // =========================================================================
    // 1) SALES SUMMARY  — Penjualan Ringkas
    // =========================================================================

    public function salesSummary(Request $request)
    {
        if ($request->ajax()) {
            $type = $request->input('period_type', 'daily');

            $summary = ReportService::salesSummary(
                type:  $type,
                date:  $request->input('date'),
                year:  $request->input('year') ? (int) $request->input('year') : null,
                month: $request->input('month') ? (int) $request->input('month') : null,
                week:  $request->input('week') ? (int) $request->input('week') : null,
            );

            return response()->json($summary);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.report_sales_summary');

        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    // =========================================================================
    // 2) SALES DETAIL  — Penjualan Detail
    // =========================================================================

    public function salesDetail(Request $request)
    {
        if ($request->ajax() && $request->has('draw')) {
            return ReportService::salesDetailDatatable($request);
        }

        // Totals endpoint (same filters, aggregate sums)
        if ($request->ajax() && $request->has('totals')) {
            return response()->json(ReportService::salesDetailTotals($request));
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.report_sales_detail');

        $statuses        = [Invoice::STATUS_PAID, Invoice::STATUS_UNPAID, Invoice::STATUS_CANCELLED];
        $paymentMethods  = Invoice::paymentMethods();
        $cashiers        = DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
        $customers       = DB::table('pos_customers')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $data = compact('page_attr', 'view', 'statuses', 'paymentMethods', 'cashiers', 'customers');
        $data['compact'] = $data;
        return view($view, $data);
    }

    // =========================================================================
    // 3) TOP ITEMS  — Produk Terlaris
    // =========================================================================

    public function topItems(Request $request)
    {
        if ($request->ajax()) {
            $type  = $request->input('period_type', 'daily');
            $limit = (int) ($request->input('limit', 20));

            $items = ReportService::topItems(
                type:  $type,
                date:  $request->input('date'),
                year:  $request->input('year') ? (int) $request->input('year') : null,
                month: $request->input('month') ? (int) $request->input('month') : null,
                week:  $request->input('week') ? (int) $request->input('week') : null,
                limit: min($limit, 100),
            );

            return response()->json(['items' => $items]);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.report_top_items');

        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    // =========================================================================
    // 4) STOCK ON HAND  — Stok Saat Ini
    // =========================================================================

    public function stock(Request $request)
    {
        if ($request->ajax() && $request->has('draw')) {
            return ReportService::stockOnHandDatatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.report_stock');

        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name']);

        // Aggregate summary
        $summary = DB::table('pos_products')
            ->select([
                DB::raw('COUNT(*) AS total_products'),
                DB::raw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_products'),
                DB::raw('COALESCE(SUM(stock_on_hand), 0) AS total_stock'),
                DB::raw('COALESCE(SUM(stock_on_hand * cost_price), 0) AS total_value_cost'),
                DB::raw('COALESCE(SUM(stock_on_hand * sell_price), 0) AS total_value_sell'),
            ])
            ->first();

        $data = compact('page_attr', 'view', 'categories', 'summary');
        $data['compact'] = $data;
        return view($view, $data);
    }

    // =========================================================================
    // 5) STOCK ADJUSTMENT & OPNAME  — Penyesuaian & Opname
    // =========================================================================

    public function stockAdjustment(Request $request)
    {
        if ($request->ajax() && $request->has('draw')) {
            return ReportService::stockAdjustmentSummaryDatatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.report_stock_adjustment');

        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }
}
