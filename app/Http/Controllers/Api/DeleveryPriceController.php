<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeleveryPrice;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
  use Illuminate\Support\Facades\Log;

class DeleveryPriceController extends Controller
{
    use ResponseTrait;

public function index()
{
    $locale = app()->getLocale(); // 'ar' or 'en'
    Log::info("Current Locale: " . $locale);

    $data = DeleveryPrice::query()->get();
    Log::info("Fetched Data: ", $data->toArray());

    $data = $data->map(function ($item) use ($locale) {
        // Ensure name is properly decoded if stored as JSON
        $nameData = is_array($item->name) ? $item->name : json_decode($item->name, true);

        Log::info("Processing Item: ", [
            'id' => $item->id,
            'name_ar' => $nameData['ar'] ?? null,
            'name_en' => $nameData['en'] ?? null
        ]);

        return [
            'id' => $item->id,
            'name' => $nameData[$locale] ?? null, // Correctly fetch name based on locale
            'price' => $item->price,
        ];
    });

    Log::info("Transformed Data: ", $data->toArray());

    return $data->isNotEmpty()
        ? $this->successResponse($data, 200, "Successfully retrieved all delivery prices")
        : $this->errorResponse(null, 500, "Error retrieving delivery prices");
}



}
