<?php

namespace App\Http\Controllers;

use App\Models\Build;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\BuildStoreRequest;
use App\Http\Requests\BuildUpdateRequest;
use App\Helpers\Helper;

class BuildController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Build::class);

        $search = $request->get('search', '');

        $builds = Build::search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('app.builds.index', compact('builds', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Build::class);

        return view('app.builds.create');
    }


    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Build = Build::create($data); // Use `create` method directly

            return to_route('builds.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

      /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Build $build): View
    {
        //$this->authorize('update', $build);

        return view('app.builds.edit', compact('build'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
    try {
        $Build = Build::findOrFail($id);

        $data = self::checkData($request);
        $Build->update($data);
        return to_route('builds.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
    }

    private function checkData($request): array
    {
        return [
            'name' => Helper::translateData($request, 'name_ar', 'name_en') ?? null,

        ];

    }



    /**
     * Display the specified resource.
     */
    public function show(Request $request, Build $build): View
    {
        //$this->authorize('view', $build);

        return view('app.builds.show', compact('build'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Build $build): RedirectResponse
    {
        //$this->authorize('delete', $build);

        $build->delete();

        return redirect()
            ->route('builds.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
