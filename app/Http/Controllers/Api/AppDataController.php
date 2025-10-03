<?php

namespace App\Http\Controllers\Api;

use App\Models\AppData;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\AppDataResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\AppDataCollection;
use App\Http\Requests\AppDataStoreRequest;
use App\Http\Requests\AppDataUpdateRequest;
use App\Traits\ResponseTrait;

class AppDataController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the AppData model
        $data = AppData::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $data->map(function ($appData) use ($locale) {
            return [
                'id' => $appData->id,
                'name' => $appData->getTranslation('name', $locale, false) ?? $appData->getTranslation('name', 'en'),
                'terms' => $appData->getTranslation('terms', $locale, false) ?? $appData->getTranslation('terms', 'en'),
                'image' => $appData->image ? url($appData->image) : null,
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all App Data")
            : $this->errorResponse("No App Data found", 404);
    }
    public function show($id)
    {
        $locale = app()->getLocale();

        // Find the AppData by ID
        $appData = AppData::find($id);

        // Check if the AppData exists
        if (!$appData) {
            return $this->errorResponse("App Data not found", 404);
        }

        // Transform the AppData data
        $data = [
            'id' => $appData->id,
            'name' => $appData->getTranslation('name', $locale, false) ?? $appData->getTranslation('name', 'en'),
            'terms' => $appData->getTranslation('terms', $locale, false) ?? $appData->getTranslation('terms', 'en'),
            'image' => $appData->image ? url($appData->image) : null,
        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the App Data");
    }



    public function destroy(Request $request, AppData $appData): Response
    {
        //$this->authorize('delete', $appData);


        if ($appData->image) {
            $imagePath = public_path($appData->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $appData->delete();

        return response()->noContent();
    }
}
