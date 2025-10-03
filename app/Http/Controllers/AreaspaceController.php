<?php

namespace App\Http\Controllers;

use App\Models\Areaspace;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\AreaspaceStoreRequest;
use App\Http\Requests\AreaspaceUpdateRequest;

class AreaspaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Areaspace::class);

        $search = $request->get('search', '');

        $areaspaces = Areaspace::search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('app.areaspaces.index', compact('areaspaces', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Areaspace::class);

        return view('app.areaspaces.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AreaspaceStoreRequest $request): RedirectResponse
    {
        //$this->authorize('create', Areaspace::class);

        $validated = $request->validated();

        $areaspace = Areaspace::create($validated);

        return redirect()
            ->route('areaspaces.edit', $areaspace)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Areaspace $areaspace): View
    {
        //$this->authorize('view', $areaspace);

        return view('app.areaspaces.show', compact('areaspace'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Areaspace $areaspace): View
    {
        //$this->authorize('update', $areaspace);

        return view('app.areaspaces.edit', compact('areaspace'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        AreaspaceUpdateRequest $request,
        Areaspace $areaspace
    ): RedirectResponse {
        //$this->authorize('update', $areaspace);

        $validated = $request->validated();

        $areaspace->update($validated);

        return redirect()
            ->route('areaspaces.edit', $areaspace)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Areaspace $areaspace
    ): RedirectResponse {
        //$this->authorize('delete', $areaspace);

        $areaspace->delete();

        return redirect()
            ->route('areaspaces.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
