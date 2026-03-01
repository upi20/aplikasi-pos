<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Customer;
use App\Models\Pos\Invoice;
use App\Models\Pos\PosClient;
use App\Models\Pos\Product;
use App\Services\Pos\InvoiceService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    /**
     * Halaman kasir POS.
     */
    public function index(Request $request)
    {
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.cashier');

        $customers = Customer::where('is_active', true)->orderBy('name')->get();

        $data = compact('page_attr', 'view', 'customers');
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Search products for POS (AJAX autocomplete).
     */
    public function searchProduct(Request $request)
    {
        $search = $request->input('q', '');

        $products = Product::where('is_active', true)
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('sku', 'LIKE', "%{$search}%");
            })
            ->select('id', 'sku', 'name', 'sell_price', 'stock_on_hand', 'unit')
            ->orderBy('name')
            ->limit(20)
            ->get();

        return response()->json($products);
    }

    /**
     * Process checkout — create invoice + items + stock movements.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method'   => ['required', 'string', 'in:CASH,TRANSFER,QR,CARD,TEMPO'],
            'due_date'         => ['nullable', 'date', 'required_if:payment_method,TEMPO'],
            'customer_id'      => ['nullable', 'integer', 'exists:' . Customer::tableName . ',id'],
            'client_id'        => ['nullable', 'integer', 'exists:' . PosClient::tableName . ',id'],
            'discount_amount'  => ['nullable', 'numeric', 'min:0'],
            'tax_amount'       => ['nullable', 'numeric', 'min:0'],
            'notes'            => ['nullable', 'string'],
            'items'            => ['required', 'array', 'min:1'],
            'items.*.product_id'      => ['required', 'integer', 'exists:' . Product::tableName . ',id'],
            'items.*.qty'             => ['required', 'integer', 'min:1'],
            'items.*.discount_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $invoice = InvoiceService::checkout(
                data: $request->only([
                    'customer_id', 'client_id', 'payment_method', 'due_date',
                    'discount_amount', 'tax_amount', 'notes', 'items',
                ]),
                cashierUserId: auth()->id(),
                strictStock: true,
            );

            return response()->json([
                'message'      => 'Transaksi berhasil!',
                'invoice_id'   => $invoice->id,
                'invoice_no'   => $invoice->invoice_no,
                'total_amount' => $invoice->total_amount,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat memproses transaksi.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
