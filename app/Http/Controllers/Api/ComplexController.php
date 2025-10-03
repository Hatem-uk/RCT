<?php

namespace App\Http\Controllers\Api;

use App\Models\Complex;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\ComplexResource;
use App\Http\Resources\ComplexCollection;
use App\Http\Requests\ComplexStoreRequest;
use App\Http\Requests\ComplexUpdateRequest;

class ComplexController extends Controller
{
    public function index(Request $request): ComplexCollection
    {
        //$this->authorize('view-any', Complex::class);

        $search = $request->get('search', '');

        $complexes = Complex::search($search)
            ->latest()
            ->paginate();

        return new ComplexCollection($complexes);
    }

    public function store(ComplexStoreRequest $request): ComplexResource
    {
        //$this->authorize('create', Complex::class);

        $validated = $request->validated();

        $complex = Complex::create($validated);

        return new ComplexResource($complex);
    }

    public function show(Request $request, Complex $complex): ComplexResource
    {
        //$this->authorize('view', $complex);

        return new ComplexResource($complex);
    }

    public function update(
        ComplexUpdateRequest $request,
        Complex $complex
    ): ComplexResource {
        //$this->authorize('update', $complex);

        $validated = $request->validated();

        $complex->update($validated);

        return new ComplexResource($complex);
    }

    public function destroy(Request $request, Complex $complex): Response
    {
        //$this->authorize('delete', $complex);

        $complex->delete();

        return response()->noContent();
    }
}
