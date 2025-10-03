<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\SubCategory;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    use ResponseTrait;
    public function index()
    {
        $locale = app()->getLocale();
        $data = Country::query()->get();
        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'name' => $locale == 'ar' ? $item->name_ar : $item->name_en,
                'code' => $item->code,
            ];
        });
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "successfully get all sub category from category")
            : $this->errorResponse(null, 500, "error get all sub category from category");
    }
}
