<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Category;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class CategoryController extends Controller
{
    private $validate_model = [
        'name' => ['required', 'string', 'max:255'],
        'is_active' => ['nullable', 'boolean'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Category::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.category');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);
            $model = new Category();
            $model->name = $request->name;
            $model->is_active = $request->is_active ?? true;
            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function update(Request $request): mixed
    {
        try {
            $model = Category::findOrFail($request->id);
            $validate = $this->validate_model;
            $validate['name'] = ['required', 'string', 'max:255', 'unique:' . Category::tableName . ',name,' . $model->id];
            $request->validate(array_merge(['id' => ['required', 'int']], $validate));

            $model->name = $request->name;
            $model->is_active = $request->is_active ?? false;
            $model->save();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(Category $model): mixed
    {
        try {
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
            foreach ($request->ids as $id) {
                $return = $this->delete(Category::find($id));
                if ($return->getStatusCode() != 200) {
                    return response()->json($return->original, $return->getStatusCode());
                }
            }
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
        return Category::findOrFail($request->id);
    }
}
