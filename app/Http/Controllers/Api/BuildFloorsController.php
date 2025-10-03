<?php

namespace App\Http\Controllers\Api;

use App\Models\Build;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\FloorResource;
use App\Http\Resources\FloorCollection;

class BuildFloorsController extends Controller
{
    public function index(Request $request, Build $build): FloorCollection
    {
        //$this->authorize('view', $build);

        $search = $request->get('search', '');

        $floors = $build
            ->floors()
            ->search($search)
            ->latest()
            ->paginate();

        return new FloorCollection($floors);
    }

    public function store(Request $request, Build $build): FloorResource
    {
        //$this->authorize('create', Floor::class);

        $validated = $request->validate([
            'name' => ['required', 'max:255', 'string'],
            'size' => ['required', 'numeric'],
        ]);

        $floor = $build->floors()->create($validated);

        return new FloorResource($floor);
    }
}
