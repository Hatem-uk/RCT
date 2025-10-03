<?php

namespace App\Http\Controllers;

use App\Models\Build;
use App\Models\Complex;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ComplexStoreRequest;
use App\Http\Requests\ComplexUpdateRequest;

class ComplexController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Complex::class);

        $search = $request->get('search', '');

        $complexes = Complex::search($search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('app.complexes.index', compact('complexes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Complex::class);

        $builds = Build::pluck('name', 'id');

        return view('app.complexes.create', compact('builds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ComplexStoreRequest $request): RedirectResponse
    {
        //$this->authorize('create', Complex::class);

        $validated = $request->validated();

        $complex = Complex::create($validated);

        return redirect()
            ->route('complexes.edit', $complex)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Complex $complex): View
    {
        //$this->authorize('view', $complex);

        return view('app.complexes.show', compact('complex'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Complex $complex): View
    {
        //$this->authorize('update', $complex);

        $builds = Build::pluck('name', 'id');

        return view('app.complexes.edit', compact('complex', 'builds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        ComplexUpdateRequest $request,
        Complex $complex
    ): RedirectResponse {
        //$this->authorize('update', $complex);

        $validated = $request->validated();

        $complex->update($validated);

        return redirect()
            ->route('complexes.edit', $complex)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Complex $complex
    ): RedirectResponse {
        //$this->authorize('delete', $complex);

        $complex->delete();

        return redirect()
            ->route('complexes.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
