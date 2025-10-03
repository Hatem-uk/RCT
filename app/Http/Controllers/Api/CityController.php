<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class CityController extends Controller
{
    use ResponseTrait;
    public function index($countryId)
    {
        $locale = app()->getLocale();
        $data = City::query()->where('country_id', $countryId)->get();
        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'name' => $locale == 'ar' ? $item->name_ar : $item->name_en,
                'code' => $item->code,
                'country_id' => $item->country_id,
            ];
        });
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "successfully get all sub category from category")
            : $this->errorResponse(null, 500, "error get all sub category from category");
    }
}
