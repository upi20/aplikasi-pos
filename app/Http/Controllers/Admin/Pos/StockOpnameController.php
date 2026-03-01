<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Product;
use App\Models\Pos\StockOpname;
use App\Services\Pos\StockOpnameService;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    /**
     * List stock opname documents (DataTables server-side).
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return StockOpname::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.stock_opname');

        $statuses = StockOpname::statuses();
        $products = Product::where('is_active', true)->orderBy('name')->get(['id', 'sku', 'name', 'stock_on_hand']);

        $can_insert = auth_can(h_prefix('store'));
        $can_submit = auth_can(h_prefix('submit'));
        $can_approve = auth_can(h_prefix('approve'));
        $can_cancel = auth_can(h_prefix('cancel'));
        $can_items = auth_can(h_prefix('items'));

        $data = compact('page_attr', 'view', 'statuses', 'products', 'can_insert', 'can_submit', 'can_approve', 'can_cancel', 'can_items');
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Create a new DRAFT opname.
     */
    public function store(Request $request)
    {
        $request->validate([
            'counted_at' => ['required', 'date'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $opname = StockOpnameService::createDraft(
                countedAt: $request->counted_at,
                notes: $request->notes,
                userId: auth()->id(),
            );

            return response()->json([
                'message' => 'Dokumen opname berhasil dibuat.',
                'data'    => $opname,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Show opname detail with items (JSON).
     */
    public function show(Request $request)
    {
        $opname = StockOpname::with(['items.product:id,sku,name,stock_on_hand', 'createdBy:id,name', 'approvedBy:id,name'])
            ->findOrFail($request->id);

        return response()->json($opname);
    }

    /**
     * Update items for a DRAFT opname.
     */
    public function updateItems(Request $request)
    {
        $request->validate([
            'id'                    => ['required', 'integer'],
            'items'                 => ['required', 'array', 'min:1'],
            'items.*.product_id'    => ['required', 'integer', 'exists:' . Product::tableName . ',id'],
            'items.*.physical_qty'  => ['required', 'integer', 'min:0'],
        ]);

        try {
            $opname = StockOpname::findOrFail($request->id);

            // Check for duplicate product_ids
            $productIds = array_column($request->items, 'product_id');
            if (count($productIds) !== count(array_unique($productIds))) {
                return response()->json(['message' => 'Produk tidak boleh duplikat dalam satu dokumen.'], 422);
            }

            StockOpnameService::updateItems($opname, $request->items);

            return response()->json(['message' => 'Item opname berhasil disimpan.']);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Submit opname (DRAFT → SUBMITTED).
     */
    public function submit(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $opname = StockOpname::findOrFail($request->id);
            StockOpnameService::submit($opname);

            return response()->json(['message' => 'Dokumen opname berhasil di-submit.']);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Approve opname (SUBMITTED → APPROVED).
     * AC-OPN-05: Only Admin (or authorized role) can approve.
     */
    public function approve(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $opname = StockOpname::findOrFail($request->id);
            StockOpnameService::approve($opname, auth()->id());

            return response()->json(['message' => 'Dokumen opname berhasil di-approve. Stok telah disesuaikan.']);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Cancel opname (DRAFT/SUBMITTED → CANCELLED).
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $opname = StockOpname::findOrFail($request->id);
            StockOpnameService::cancel($opname);

            return response()->json(['message' => 'Dokumen opname berhasil dibatalkan.']);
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
