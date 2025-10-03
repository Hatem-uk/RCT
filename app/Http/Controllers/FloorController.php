<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\Build;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\FloorStoreRequest;
use App\Http\Requests\FloorUpdateRequest;
use App\Traits\HasActive;
  use Spatie\Translatable\HasTranslations;
  use App\Helpers\Helper;

class FloorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Floor::class);

        $search = $request->get('search', '');

        $floors = Floor::search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('app.floors.index', compact('floors', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Floor::class);

        $builds = Build::pluck('name', 'id');

        return view('app.floors.create', compact('builds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Floor = Floor::create($data); // Use `create` method directly

            return to_route('floors.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }


        /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Floor $floor): View
    {
        //$this->authorize('update', $floor);

        $builds = Build::pluck('name', 'id');

        return view('app.floors.edit', compact('floor', 'builds'));
    }

    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, $id)
    {
    try {
        $Floor = Floor::findOrFail($id);

        $data = self::checkData($request);
        $Floor->update($data);
        return to_route('floors.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
    }
    private function checkData($request): array
    {
        return [
            'name' => Helper::translateData($request, 'name_ar', 'name_en') ?? null,
             'size' => $request->input('size'),
            'build_id' => $request->input('build_id'),

        ];
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, Floor $floor): View
    {
        //$this->authorize('view', $floor);

        return view('app.floors.show', compact('floor'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Floor $floor): RedirectResponse
    {
        //$this->authorize('delete', $floor);

        $floor->delete();

        return redirect()
            ->route('floors.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
