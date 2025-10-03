<?php

namespace App\Http\Controllers\Api;

use App\Models\Build;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ComplexResource;
use App\Http\Resources\ComplexCollection;

class BuildComplexesController extends Controller
{
    public function index(Request $request, Build $build): ComplexCollection
    {
        //$this->authorize('view', $build);

        $search = $request->get('search', '');

        $complexes = $build
            ->complexes()
            ->search($search)
            ->latest()
            ->paginate(15);

        return new ComplexCollection($complexes);
    }

    public function store(Request $request, Build $build): ComplexResource
    {
        //$this->authorize('create', Complex::class);

        $validated = $request->validate([
            'floorcount' => ['required', 'numeric'],
            'departmentcount' => ['required', 'numeric'],
        ]);

        $complex = $build->complexes()->create($validated);

        return new ComplexResource($complex);
    }
}
