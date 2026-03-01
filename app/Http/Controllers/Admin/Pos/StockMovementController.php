<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Product;
use App\Models\Pos\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    /**
     * List stock movements (DataTables server-side).
     */
    public function index(Request $request)
    {
        if (request()->ajax()) {
            return StockMovement::datatable($request);
        }

        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.stock_movement');

        $products = Product::where('is_active', true)->orderBy('name')->get(['id', 'sku', 'name']);
        $movementTypes = [
            StockMovement::TYPE_SALE,
            StockMovement::TYPE_SALE_VOID,
            StockMovement::TYPE_ADJUSTMENT,
            StockMovement::TYPE_STOCK_OPNAME,
            StockMovement::TYPE_INITIAL,
            StockMovement::TYPE_RECEIVING,
        ];

        $data = compact('page_attr', 'view', 'products', 'movementTypes');
        $data['compact'] = $data;
        return view($view, $data);
    }
}
