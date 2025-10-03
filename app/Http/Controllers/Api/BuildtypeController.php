<?php

namespace App\Http\Controllers\Api;

use App\Models\Buildtype;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\BuildtypeResource;
use App\Http\Resources\BuildtypeCollection;
use App\Http\Requests\BuildtypeStoreRequest;
use App\Http\Requests\BuildtypeUpdateRequest;
use App\Traits\ResponseTrait;

class BuildtypeController extends Controller
{

    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the Buildtype model
        $data = Buildtype::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $data->map(function ($buildtype) use ($locale) {
            return [
                'id' => $buildtype->id,
                'name' => $buildtype->getTranslation('name', $locale, false) ?? $buildtype->getTranslation('name', 'en'),
                'price' => $buildtype->price,
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Buildtypes")
            : $this->errorResponse("No Buildtypes found", 404);
    }


    public function show($id)
{
    $locale = app()->getLocale();

    // Find the Buildtype by ID
    $buildtype = Buildtype::find($id);

    // Check if the Buildtype exists
    if (!$buildtype) {
        return $this->errorResponse("Buildtype not found", 404);
    }

    // Transform the Buildtype data
    $data = [
        'id' => $buildtype->id,
        'name' => $buildtype->getTranslation('name', $locale, false) ?? $buildtype->getTranslation('name', 'en'),
        'price' => $buildtype->price,
    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the Buildtype");
}


}
