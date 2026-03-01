<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Product;
use App\Models\Pos\StockAdjustment;
use App\Services\Pos\StockAdjustmentService;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    /**
     * List stock adjustments (DataTables server-side).
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return StockAdjustment::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.stock_adjustment');

        $statuses = StockAdjustment::statuses();
        $products = Product::where('is_active', true)->orderBy('name')->get(['id', 'sku', 'name', 'stock_on_hand']);

        $can_insert = auth_can(h_prefix('store'));
        $can_submit = auth_can(h_prefix('submit'));
        $can_cancel = auth_can(h_prefix('cancel'));
        $can_items  = auth_can(h_prefix('items'));

        $data = compact('page_attr', 'view', 'statuses', 'products', 'can_insert', 'can_submit', 'can_cancel', 'can_items');
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Create a new DRAFT adjustment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
            'notes'  => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $adj = StockAdjustmentService::createDraft(
                reason: $request->reason,
                notes: $request->notes,
                userId: auth()->id(),
            );

            return response()->json([
                'message' => 'Dokumen penyesuaian stok berhasil dibuat.',
                'data'    => $adj,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Show adjustment detail with items (JSON).
     */
    public function show(Request $request)
    {
        $adj = StockAdjustment::with(['items.product:id,sku,name,stock_on_hand', 'createdBy:id,name'])
            ->findOrFail($request->id);

        return response()->json($adj);
    }

    /**
     * Update items for a DRAFT adjustment.
     */
    public function updateItems(Request $request)
    {
        $request->validate([
            'id'                    => ['required', 'integer'],
            'items'                 => ['required', 'array', 'min:1'],
            'items.*.product_id'    => ['required', 'integer', 'exists:' . Product::tableName . ',id'],
            'items.*.qty_change'    => ['required', 'integer', 'not_in:0'],
            'items.*.notes'         => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $adj = StockAdjustment::findOrFail($request->id);

            // Check for duplicate product_ids
            $productIds = array_column($request->items, 'product_id');
            if (count($productIds) !== count(array_unique($productIds))) {
                return response()->json(['message' => 'Produk tidak boleh duplikat dalam satu dokumen.'], 422);
            }

            StockAdjustmentService::updateItems($adj, $request->items);

            return response()->json(['message' => 'Item penyesuaian berhasil disimpan.']);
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
     * Submit adjustment (DRAFT → SUBMITTED). Creates stock movements.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $adj = StockAdjustment::findOrFail($request->id);
            StockAdjustmentService::submit($adj);

            return response()->json(['message' => 'Penyesuaian stok berhasil di-submit. Stok telah disesuaikan.']);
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
     * Cancel adjustment (DRAFT → CANCELLED).
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $adj = StockAdjustment::findOrFail($request->id);
            StockAdjustmentService::cancel($adj);

            return response()->json(['message' => 'Dokumen penyesuaian berhasil dibatalkan.']);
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
