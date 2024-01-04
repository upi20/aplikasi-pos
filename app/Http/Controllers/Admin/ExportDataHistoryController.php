<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExportDataHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Config\Exception\ValidationException;

class ExportDataHistoryController extends Controller
{

    public function index(Request $request)
    {
        if (request()->ajax()) {
            return ExportDataHistory::datatable($request);
        }
        $page_attr = adminBreadcumb(h_prefix());
        $view = path_view('pages.admin.export_data_history');
        $showDelete = $request->delete == 1;
        $data = compact('page_attr', 'view', 'showDelete');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function user_select2(Request $request)
    {
        try {
            $model = User::select(['id', DB::raw("concat(name, ' | ', email) as text")])
                ->whereRaw("(`name` like '%$request->search%' or `email` like '%$request->search%')")
                ->orderBy('name')
                ->limit(10);

            $result = $model->get()->toArray();
            if ($request->with_empty) $result = array_merge([['id' => '', 'text' => 'Semua Pengguna']], $result);

            return response()->json(['results' => $result]);
        } catch (\Exception $error) {
            return response()->json($error, 500);
        }
    }

    public function delete(ExportDataHistory $model): mixed
    {
        try {
            $model->delete();
            // delete file
            if ($model->file) {
                $path = public_path(ExportDataHistory::file_folder . '/' . $model->file);
                delete_file($path);
            }

            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }
}
