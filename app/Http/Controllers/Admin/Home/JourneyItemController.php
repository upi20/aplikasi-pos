<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use App\Models\Home\Journey;
use App\Models\Home\JourneyItem;
use Illuminate\Http\Request;
use League\Config\Exception\ValidationException;

class JourneyItemController extends Controller
{
    private $validate_model = [
        'journey_id' => ['required', 'integer'],
        'urutan' => ['nullable', 'integer'],
        'nama' => ['required', 'string'],
    ];

    public function index(Request $request, Journey $journey)
    {
        $page_attr = adminBreadcumb(h_prefix(min: 2), isChild: true, title: 'Journey Item');
        $page_attr['navigation'] = h_prefix(min: 2);
        $view = path_view('pages.admin.home.journey_item');
        $data = compact('page_attr', 'view', 'journey');
        $data['compact'] = $data;
        return view($view, $data);
    }

    public function datatable(Request $request)
    {
        return JourneyItem::datatable($request);
    }

    public function insert(Request $request): mixed
    {
        try {
            $request->validate($this->validate_model);

            $model = new JourneyItem();
            $urutan = $request->urutan ?? ((JourneyItem::whereJourneyId($request->journey_id)->max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->journey_id = $request->journey_id;
            $model->nama = $request->nama;
            $model->save();

            Journey::feClearCache();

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
            $model = JourneyItem::findOrFail($request->id);
            $request->validate(array_merge(['id' => [
                'required', 'int',
            ]], $this->validate_model));

            $urutan = $request->urutan ?? ((JourneyItem::whereJourneyId($request->journey_id)->max('urutan') ?? 0) + 1);
            $model->urutan = $urutan;
            $model->journey_id = $request->journey_id;
            $model->nama = $request->nama;
            $model->save();

            Journey::feClearCache();
            return response()->json();
        } catch (ValidationException $error) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $error,
            ], 500);
        }
    }

    public function delete(JourneyItem $model): mixed
    {
        try {
            $model->delete();
            Journey::feClearCache();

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
                $return = $this->delete(JourneyItem::find($id));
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
        return JourneyItem::findOrFail($request->id);
    }

    public function perbaiki_urutan(Request $request)
    {
        return JourneyItem::perbaiki_urutan($request->journey_id);
    }
}
