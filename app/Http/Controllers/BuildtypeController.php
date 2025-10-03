<?php

namespace App\Http\Controllers;

use App\Models\Buildtype;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\BuildtypeStoreRequest;
use App\Http\Requests\BuildtypeUpdateRequest;
use App\Helpers\Helper;

class BuildtypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Buildtype::class);

        $search = $request->get('search', '');

        $buildtypes = Buildtype::search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('app.buildtypes.index', compact('buildtypes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Buildtype::class);

        return view('app.buildtypes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Buildtype = Buildtype::create($data); // Use `create` method directly

            return to_route('buildtypes.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
   /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Buildtype $buildtype): View
    {
        //$this->authorize('update', $buildtype);

        return view('app.buildtypes.edit', compact('buildtype'));
    }

    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, $id)
    {
    try {
        $Buildtype = Buildtype::findOrFail($id);

        $data = self::checkData($request);
        $Buildtype->update($data);
        return to_route('buildtypes.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
    }


    private function checkData($request): array
    {
        return [
            'name' => Helper::translateData($request, 'name_ar', 'name_en') ?? null,
            'price' => $request->input('price'),

        ];
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request, Buildtype $buildtype): View
    {
        //$this->authorize('view', $buildtype);

        return view('app.buildtypes.show', compact('buildtype'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Buildtype $buildtype
    ): RedirectResponse {
        //$this->authorize('delete', $buildtype);

        $buildtype->delete();

        return redirect()
            ->route('buildtypes.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
