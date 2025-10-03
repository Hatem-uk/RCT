<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    use ResponseTrait;

    public function index($categoryId)
    {
        $locale = app()->getLocale();
        $data = SubCategory::where('category_id', $categoryId)->where(function ($query) {
            $query->where('status', 1);
        })->get();
        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                'image' => url($item->image),
                'category_id' => $item->category_id,
            ];
        });
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "successfully get all sub category from category")
            : $this->errorResponse(null, 500, "error get all sub category from category");
    }
}
