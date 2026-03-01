<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Product;
use App\Models\Pos\Category;
use App\Models\Pos\StockMovement;
use App\Services\Pos\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class ProductController extends Controller
{
    private $validate_model = [
        'sku' => ['required', 'string', 'max:255'],
        'name' => ['required', 'string', 'max:255'],
        'category_id' => ['nullable', 'integer', 'exists:' . Category::tableName . ',id'],
        'unit' => ['required', 'string', 'max:50'],
        'sell_price' => ['required', 'numeric', 'min:0'],
        'cost_price' => ['nullable', 'numeric', 'min:0'],
        'is_active' => ['nullable', 'boolean'],
        'description' => ['nullable', 'string'],
    ];

    private $image_folder = Product::image_folder;

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Product::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.product');
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $data = compact('page_attr', 'view', 'categories');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $validate = $this->validate_model;
            $validate['sku'][] = 'unique:' . Product::tableName;
            $validate['stock_initial'] = ['nullable', 'numeric', 'min:0'];
            $request->validate($validate);

            DB::beginTransaction();

            $model = new Product();
            $model->sku = $request->sku;
            $model->name = $request->name;
            $model->category_id = $request->category_id ?: null;
            $model->unit = $request->unit ?? 'pcs';
            $model->sell_price = $request->sell_price;
            $model->cost_price = $request->cost_price;
            $model->is_active = $request->is_active ?? true;
            $model->description = $request->description;
            $model->stock_on_hand = 0; // Will be set via StockService if stock_initial > 0

            // Handle foto upload
            if ($image = $request->file('foto')) {
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
                $model->foto = $foto;
            }

            $model->save();

            // Catat stock movement jika ada stok awal (via StockService)
            if (($request->stock_initial ?? 0) > 0) {
                StockService::recordMovement(
                    productId: $model->id,
                    refType: StockMovement::REF_ADJUSTMENT,
                    refId: null,
                    movementType: StockMovement::TYPE_INITIAL,
                    qtyChange: (int) $request->stock_initial,
                    userId: auth()->id(),
                    notes: 'Stok awal',
                );
            }

            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            DB::rollBack();
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function update(Request $request): mixed
    {
        try {
            $model = Product::findOrFail($request->id);
            $validate = $this->validate_model;
            $validate['sku'] = ['required', 'string', 'max:255', 'unique:' . Product::tableName . ',sku,' . $model->id];
            $request->validate(array_merge(['id' => ['required', 'int']], $validate));

            $model->sku = $request->sku;
            $model->name = $request->name;
            $model->category_id = $request->category_id ?: null;
            $model->unit = $request->unit ?? 'pcs';
            $model->sell_price = $request->sell_price;
            $model->cost_price = $request->cost_price;
            $model->is_active = $request->is_active ?? false;
            $model->description = $request->description;

            // Handle foto upload
            if ($image = $request->file('foto')) {
                // Hapus foto lama
                if ($model->foto) {
                    $old = public_path($this->image_folder . '/' . $model->foto);
                    if (file_exists($old)) unlink($old);
                }
                $foto = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move(public_path($this->image_folder), $foto);
                $model->foto = $foto;
            }

            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Product $model): mixed
    {
        try {
            // Hapus foto
            if ($model->foto) {
                $path = public_path($this->image_folder . '/' . $model->foto);
                if (file_exists($path)) unlink($path);
            }
            $model->delete();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete_bulk(Request $request): mixed
    {
        try {
            DB::beginTransaction();
            foreach ($request->ids as $id) {
                $return = $this->delete(Product::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
            }
            DB::commit();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function find(Request $request)
    {
        $product = Product::with('category')->findOrFail($request->id);
        return $product;
    }
}
