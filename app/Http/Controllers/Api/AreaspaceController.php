<?php

namespace App\Http\Controllers\Api;

use App\Models\Areaspace;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\AreaspaceResource;
use App\Http\Resources\AreaspaceCollection;
use App\Http\Requests\AreaspaceStoreRequest;
use App\Http\Requests\AreaspaceUpdateRequest;

class AreaspaceController extends Controller
{
    public function index(Request $request): AreaspaceCollection
    {
        //$this->authorize('view-any', Areaspace::class);

        $search = $request->get('search', '');

        $areaspaces = Areaspace::search($search)
            ->latest()
            ->paginate();

        return new AreaspaceCollection($areaspaces);
    }

    public function store(AreaspaceStoreRequest $request): AreaspaceResource
    {
        //$this->authorize('create', Areaspace::class);

        $validated = $request->validated();

        $areaspace = Areaspace::create($validated);

        return new AreaspaceResource($areaspace);
    }

    public function show(
        Request $request,
        Areaspace $areaspace
    ): AreaspaceResource {
        //$this->authorize('view', $areaspace);

        return new AreaspaceResource($areaspace);
    }

    public function update(
        AreaspaceUpdateRequest $request,
        Areaspace $areaspace
    ): AreaspaceResource {
        //$this->authorize('update', $areaspace);

        $validated = $request->validated();

        $areaspace->update($validated);

        return new AreaspaceResource($areaspace);
    }

    public function destroy(Request $request, Areaspace $areaspace): Response
    {
        //$this->authorize('delete', $areaspace);

        $areaspace->delete();

        return response()->noContent();
    }
}
