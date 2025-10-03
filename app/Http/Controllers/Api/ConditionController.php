<?php

namespace App\Http\Controllers\Api;

use App\Models\Condition;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\ConditionResource;
use App\Http\Resources\ConditionCollection;
use App\Http\Requests\ConditionStoreRequest;
use App\Http\Requests\ConditionUpdateRequest;
use App\Traits\ResponseTrait;
class ConditionController extends Controller
{
    use ResponseTrait;

    public function index()
{
    $locale = app()->getLocale();

    // Retrieve data from the Condition model
    $data = Condition::query()
        ->orderByDesc('created_at') // Order by latest creation date
        ->get();

    // Transform the data
    $data = $data->map(function ($condition) use ($locale) {
        return [
            'id' => $condition->id,
            'condition' => $condition->getTranslation('condition', $locale, false) ?? $condition->getTranslation('condition', 'en'),
                             'created_at' => $condition->created_at->format('Y-m-d H:i:s'),

        ];
    });

    // Return a successful or error response
    return $data->isNotEmpty()
        ? $this->successResponse($data, 200, "Successfully fetched all Conditions")
        : $this->errorResponse("No Conditions found", 404);
}


public function show($id)
{
    $locale = app()->getLocale();

    // Find the Condition by ID
    $condition = Condition::find($id);

    // Check if the Condition exists
    if (!$condition) {
        return $this->errorResponse("Condition not found", 404);
    }

    // Transform the Condition data
    $data = [
        'id' => $condition->id,
        'condition' => $condition->getTranslation('condition', $locale, false) ?? $condition->getTranslation('condition', 'en'),
    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the Condition");
}

    public function update(
        ConditionUpdateRequest $request,
        Condition $condition
    ): ConditionResource {
        //$this->authorize('update', $condition);

        $validated = $request->validated();

        $condition->update($validated);

        return new ConditionResource($condition);
    }

    public function destroy(Request $request, Condition $condition): Response
    {
        //$this->authorize('delete', $condition);

        $condition->delete();

        return response()->noContent();
    }
}
