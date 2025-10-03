<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Models\SubCategory;

class CategoryController extends Controller
{
    use ResponseTrait;
public function index()
    {
        $locale = app()->getLocale();

        $categories = Category::with(['subCategories' => function ($query) {
            $query->where('status', 1);
        }])
        ->where('status', 1)
        ->orderByDesc('created_at')
        ->get();

        $data = $categories->map(function ($category) use ($locale) {
            return [
                'id' => $category->id,
                'name' => $category->getTranslation('name', $locale, false) ?? $category->getTranslation('name', 'en'),
                'description' => $category->getTranslation('description', $locale, false) ?? $category->getTranslation('description', 'en'),
                'image' => url($category->image),
                'subcategories' => $category->subCategories->map(function ($sub) use ($locale) {
                    return [
                        'id' => $sub->id,
                        'name' => $sub->getTranslation('name', $locale, false) ?? $sub->getTranslation('name', 'en'),
                        'description' => $sub->getTranslation('description', $locale, false) ?? $sub->getTranslation('description', 'en'),
                        'image' => url($sub->image),
                        'category_id' => $sub->category_id,
                    ];
                }),
            ];
        });

        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all categories with subcategories.")
            : $this->errorResponse("Failed to fetch categories.", 500);
    }
}
