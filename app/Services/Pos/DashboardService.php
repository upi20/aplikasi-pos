<?php

namespace App\Services\Pos;

use App\Models\Pos\Invoice;
use App\Models\Pos\InvoiceItem;
use App\Models\Pos\Product;
use App\Models\Pos\Category;
use App\Models\Pos\Customer;
use App\Models\Pos\Supplier;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Get all dashboard summary data.
     */
    public static function getSummary(): array
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        return [
            'cards'            => self::getSummaryCards($today, $startOfMonth, $endOfMonth),
            'sales_chart'      => self::getSalesChart(),
            'top_products'     => self::getTopProducts($startOfMonth, $endOfMonth),
            'recent_invoices'  => self::getRecentInvoices(),
            'low_stock'        => self::getLowStockProducts(),
            'payment_methods'  => self::getPaymentMethodBreakdown($startOfMonth, $endOfMonth),
        ];
    }

    /**
     * Summary cards: key metrics.
     */
    private static function getSummaryCards(Carbon $today, Carbon $startOfMonth, Carbon $endOfMonth): array
    {
        // Revenue today
        $revenueToday = Invoice::where('status', Invoice::STATUS_PAID)
            ->whereDate('issued_at', $today)
            ->sum('total_amount');

        // Revenue this month
        $revenueMonth = Invoice::where('status', Invoice::STATUS_PAID)
            ->whereBetween('issued_at', [$startOfMonth, $endOfMonth])
            ->sum('total_amount');

        // Total invoices today
        $invoicesToday = Invoice::notCancelled()
            ->whereDate('issued_at', $today)
            ->count();

        // Total invoices this month
        $invoicesMonth = Invoice::notCancelled()
            ->whereBetween('issued_at', [$startOfMonth, $endOfMonth])
            ->count();

        // Active products
        $totalProducts = Product::active()->count();

        // Low stock products (stock <= 5)
        $lowStock = Product::active()->where('stock_on_hand', '<=', 5)->count();

        // Total customers
        $totalCustomers = Customer::count();

        // Unpaid invoices
        $unpaidInvoices = Invoice::where('status', Invoice::STATUS_UNPAID)->count();

        return [
            'revenue_today'    => (float) $revenueToday,
            'revenue_month'    => (float) $revenueMonth,
            'invoices_today'   => $invoicesToday,
            'invoices_month'   => $invoicesMonth,
            'total_products'   => $totalProducts,
            'low_stock'        => $lowStock,
            'total_customers'  => $totalCustomers,
            'unpaid_invoices'  => $unpaidInvoices,
        ];
    }

    /**
     * Daily sales for the last 30 days (for chart).
     */
    private static function getSalesChart(): array
    {
        $startDate = Carbon::now()->subDays(29)->startOfDay();

        $sales = Invoice::where('status', Invoice::STATUS_PAID)
            ->where('issued_at', '>=', $startDate)
            ->selectRaw('DATE(issued_at) as date, SUM(total_amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $dates = [];
        $totals = [];
        $counts = [];

        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays(29 - $i)->format('Y-m-d');
            $dates[] = $date;
            $totals[] = isset($sales[$date]) ? (float) $sales[$date]->total : 0;
            $counts[] = isset($sales[$date]) ? (int) $sales[$date]->count : 0;
        }

        return [
            'dates'  => $dates,
            'totals' => $totals,
            'counts' => $counts,
        ];
    }

    /**
     * Top 10 best-selling products this month.
     */
    private static function getTopProducts(Carbon $startOfMonth, Carbon $endOfMonth): array
    {
        return InvoiceItem::join('pos_invoices', 'pos_invoices.id', '=', 'pos_invoice_items.invoice_id')
            ->where('pos_invoices.status', Invoice::STATUS_PAID)
            ->whereBetween('pos_invoices.issued_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('pos_invoice_items.product_name_snapshot as name, SUM(pos_invoice_items.qty) as total_qty, SUM(pos_invoice_items.line_total) as total_revenue')
            ->groupBy('pos_invoice_items.product_name_snapshot')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get()
            ->toArray();
    }

    /**
     * Recent 10 invoices.
     */
    private static function getRecentInvoices(): array
    {
        return Invoice::with(['customer:id,name', 'cashier:id,name'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($inv) {
                return [
                    'invoice_no'     => $inv->invoice_no,
                    'issued_at'      => $inv->issued_at?->format('d/m/Y H:i'),
                    'customer'       => $inv->customer?->name ?? '-',
                    'cashier'        => $inv->cashier?->name ?? '-',
                    'total_amount'   => (float) $inv->total_amount,
                    'status'         => $inv->status,
                    'payment_method' => $inv->payment_method,
                ];
            })
            ->toArray();
    }

    /**
     * Products with low stock (stock_on_hand <= 5).
     */
    private static function getLowStockProducts(): array
    {
        return Product::active()
            ->where('stock_on_hand', '<=', 5)
            ->orderBy('stock_on_hand')
            ->limit(10)
            ->select('name', 'sku', 'stock_on_hand', 'unit')
            ->get()
            ->toArray();
    }

    /**
     * Payment method breakdown this month.
     */
    private static function getPaymentMethodBreakdown(Carbon $startOfMonth, Carbon $endOfMonth): array
    {
        return Invoice::where('status', Invoice::STATUS_PAID)
            ->whereBetween('issued_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->toArray();
    }
}
