<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Product;
use App\Models\Pos\Receiving;
use App\Models\Pos\Supplier;
use App\Services\Pos\ReceivingService;
use Illuminate\Http\Request;

class ReceivingController extends Controller
{
    /**
     * List receivings (DataTables server-side).
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Receiving::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.receiving');

        $statuses  = Receiving::statuses();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $products  = Product::where('is_active', true)->orderBy('name')->get(['id', 'sku', 'name', 'cost_price', 'stock_on_hand']);

        $can_insert = auth_can(h_prefix('store'));
        $can_submit = auth_can(h_prefix('submit'));
        $can_cancel = auth_can(h_prefix('cancel'));
        $can_items  = auth_can(h_prefix('items'));

        $data = compact('page_attr', 'view', 'statuses', 'suppliers', 'products', 'can_insert', 'can_submit', 'can_cancel', 'can_items');
        $data['compact'] = $data;
        return view($view, $data);
    }

    /**
     * Create a new DRAFT receiving.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => ['nullable', 'integer', 'exists:' . Supplier::tableName . ',id'],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $rcv = ReceivingService::createDraft(
                supplierId: $request->supplier_id ?: null,
                notes: $request->notes,
                userId: auth()->id(),
            );

            return response()->json([
                'message' => 'Dokumen penerimaan barang berhasil dibuat.',
                'data'    => $rcv,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Show receiving detail with items (JSON).
     */
    public function show(Request $request)
    {
        $rcv = Receiving::with([
            'items.product:id,sku,name,cost_price,stock_on_hand',
            'supplier:id,name',
            'createdBy:id,name',
        ])->findOrFail($request->id);

        return response()->json($rcv);
    }

    /**
     * Update items for a DRAFT receiving.
     */
    public function updateItems(Request $request)
    {
        $request->validate([
            'id'                   => ['required', 'integer'],
            'items'                => ['required', 'array', 'min:1'],
            'items.*.product_id'   => ['required', 'integer', 'exists:' . Product::tableName . ',id'],
            'items.*.qty'          => ['required', 'integer', 'min:1'],
            'items.*.cost_price'   => ['nullable', 'numeric', 'min:0'],
            'items.*.notes'        => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $rcv = Receiving::findOrFail($request->id);

            // Check for duplicate product_ids
            $productIds = array_column($request->items, 'product_id');
            if (count($productIds) !== count(array_unique($productIds))) {
                return response()->json(['message' => 'Produk tidak boleh duplikat dalam satu dokumen.'], 422);
            }

            ReceivingService::updateItems($rcv, $request->items);

            return response()->json(['message' => 'Item penerimaan berhasil disimpan.']);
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
     * Submit receiving (DRAFT → SUBMITTED). Creates stock movements.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $rcv = Receiving::findOrFail($request->id);
            ReceivingService::submit($rcv);

            return response()->json(['message' => 'Penerimaan barang berhasil di-submit. Stok telah ditambahkan.']);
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
     * Cancel receiving (DRAFT → CANCELLED).
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
        ]);

        try {
            $rcv = Receiving::findOrFail($request->id);
            ReceivingService::cancel($rcv);

            return response()->json(['message' => 'Dokumen penerimaan berhasil dibatalkan.']);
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
