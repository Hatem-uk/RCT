<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\SubCategory;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();
        $data = Slider::query()->get();
        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'title' => $item->getTranslation('title', $locale, false) ?? $item->getTranslation('title', 'en'),
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                'image' => url($item->image),
            ];
        });
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "successfully get all sub category from category")
            : $this->errorResponse(null, 500, "error get all sub category from category");
    }
}
