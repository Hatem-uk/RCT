<?php

namespace App\Http\Controllers\Api;

use App\Models\Build;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\BuildResource;
use App\Http\Resources\BuildCollection;
use App\Http\Requests\BuildStoreRequest;
use App\Http\Requests\BuildUpdateRequest;
use App\Traits\ResponseTrait;

class BuildController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the Build model
        $data = Build::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $data->map(function ($build) use ($locale) {
            return [
                'id' => $build->id,
                'name' => $build->getTranslation('name', $locale, false) ?? $build->getTranslation('name', 'en'),
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Builds")
            : $this->errorResponse("No Builds found", 404);
    }

    public function show($id)
    {
        $locale = app()->getLocale();

        // Find the Build by ID
        $build = Build::find($id);

        // Check if the Build exists
        if (!$build) {
            return $this->errorResponse("Build not found", 404);
        }

        // Transform the Build data
        $data = [
            'id' => $build->id,
            'name' => $build->getTranslation('name', $locale, false) ?? $build->getTranslation('name', 'en'),
        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the Build");
    }

    public function update(
        BuildUpdateRequest $request,
        Build $build
    ): BuildResource {
        //$this->authorize('update', $build);

        $validated = $request->validated();

        $build->update($validated);

        return new BuildResource($build);
    }

    public function destroy(Request $request, Build $build): Response
    {
        //$this->authorize('delete', $build);

        $build->delete();

        return response()->noContent();
    }
}
