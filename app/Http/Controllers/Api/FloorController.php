<?php

namespace App\Http\Controllers\Api;

use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\FloorResource;
use App\Http\Resources\FloorCollection;
use App\Http\Requests\FloorStoreRequest;
use App\Http\Requests\FloorUpdateRequest;
use App\Traits\ResponseTrait;

class FloorController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the Floor model
        $data = Floor::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $data->map(function ($floor) use ($locale) {
            return [
                'id' => $floor->id,
                'name' => $floor->getTranslation('name', $locale, false) ?? $floor->getTranslation('name', 'en'),
                'size' => $floor->size,
                'build_id' => $floor->build_id,
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Floors")
            : $this->errorResponse("No Floors found", 404);
    }

    public function show($id)
{
    $locale = app()->getLocale();

    // Find the Floor by ID
    $floor = Floor::find($id);

    // Check if the Floor exists
    if (!$floor) {
        return $this->errorResponse("Floor not found", 404);
    }

    // Transform the Floor data
    $data = [
        'id' => $floor->id,
        'name' => $floor->getTranslation('name', $locale, false) ?? $floor->getTranslation('name', 'en'),
        'size' => $floor->size,
        'build_id' => $floor->build_id,
    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the Floor");
}


    public function destroy(Request $request, Floor $floor): Response
    {
        //$this->authorize('delete', $floor);

        $floor->delete();

        return response()->noContent();
    }
}
