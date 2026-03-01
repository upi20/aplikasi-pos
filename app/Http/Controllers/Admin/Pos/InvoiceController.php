<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Invoice;
use App\Services\Pos\InvoiceService;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class InvoiceController extends Controller
{
    /**
     * List invoice (DataTables).
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Invoice::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.invoice');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Show invoice detail (JSON for modal or full page).
     */
    public function show(Request $request)
    {
        $invoice = Invoice::with(['items', 'customer', 'client', 'cashier', 'cancelledByUser'])
            ->findOrFail($request->id);

        return response()->json($invoice);
    }

    /**
     * Print/view invoice (HTML page, standalone layout).
     */
    public function print(Invoice $invoice)
    {
        $invoice->load(['items', 'customer', 'client', 'cashier']);

        $view = 'pages.admin.pos.invoice_print';
        return view($view, compact('invoice'));
    }

    /**
     * Void/cancel invoice.
     */
    public function void(Request $request): mixed
    {
        $request->validate([
            'id'     => ['required', 'integer'],
            'reason' => ['required', 'string', 'min:3'],
        ]);

        try {
            $invoice = Invoice::findOrFail($request->id);
            InvoiceService::voidInvoice($invoice, auth()->id(), $request->reason);
            return response()->json(['message' => 'Invoice berhasil dibatalkan.']);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
