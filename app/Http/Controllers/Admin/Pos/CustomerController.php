<?php

namespace App\Http\Controllers\Admin\Pos;

use App\Http\Controllers\Controller;
use App\Models\Pos\Customer;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class CustomerController extends Controller
{
    private $validate_model = [
        'name' => ['required', 'string', 'max:255'],
        'phone' => ['nullable', 'string', 'max:50'],
        'email' => ['nullable', 'email', 'max:255'],
        'address' => ['nullable', 'string'],
        'notes' => ['nullable', 'string'],
        'is_active' => ['nullable', 'boolean'],
    ];

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return Customer::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.pos.customer');
        $data = compact('page_attr', 'view');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);
            $model = new Customer();
            $model->name = $request->name;
            $model->phone = $request->phone;
            $model->email = $request->email;
            $model->address = $request->address;
            $model->notes = $request->notes;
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
            $model = Customer::findOrFail($request->id);
            $request->validate(array_merge(['id' => ['required', 'int']], $this->validate_model));

            $model->name = $request->name;
            $model->phone = $request->phone;
            $model->email = $request->email;
            $model->address = $request->address;
            $model->notes = $request->notes;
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

    public function delete(Customer $model): mixed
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
                $return = $this->delete(Customer::find($id));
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
        return Customer::findOrFail($request->id);
    }
}
