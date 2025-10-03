<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Models\GoodList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $locale = app()->getLocale();
        $perPage = $request->input('per_page', 15); // Default to 15 items per page

        // Cache the products query results (optional: set cache duration)
        $cacheKey = 'products_' . md5(json_encode($request->all()));
        $products = Cache::remember($cacheKey, 60, function () use ($request, $perPage) {
            // Start query builder
            $query = Product::query()
                ->select('id', 'name', 'description', 'image', 'image1', 'image2', 'normalPrice', 'discount', 'tax', 'price', 'quantity', 'seller_id', 'category_id', 'sub_category_id', 'city_id')
                ->where('quantity', '>', 0);

            // Apply filters based on the request parameters
            if ($request->has('seller_id')) {
                $query->where('seller_id', $request->seller_id);
            }

            if ($request->has('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            if ($request->has('sub_category_id')) {
                $query->where('sub_category_id', $request->sub_category_id);
            }

            if ($request->has('product_id')) {
                $query->where('id', $request->product_id);
            }

            if ($request->has('price')) {
                $query->where('price', $request->price);
            }

            // Paginate the results
            return $query->with(['city', 'category', 'subCategory'])
                         ->orderByDesc('created_at')
                         ->paginate($perPage);
        });

        // Retrieve the good list for the authenticated user
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'products')
            ->get();

        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Map the paginated products to the desired format
        $data = $products->getCollection()->map(function ($item) use ($locale, $userGoodListMap) {
            return [
                'id' => $item->id,
                'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                'image' => $item->image,
                'image1' => $item->image1,
                'image2' => $item->image2,
                'normalPrice' => $item->normalPrice,
                'discount' => $item->discount,
                'tax' => $item->tax,
                'price' => $item->price,
                'city' => $locale == 'ar' ? $item->city->name_ar : $item->city->name_en,
                'quantity' => $item->quantity,
                'seller_id' => $item->seller_id,
                'category' => $locale == 'ar' ? $item->category->getTranslation('name', 'ar') : $item->category->getTranslation('name', 'en'),
                'sub_category' => $locale == 'ar' ? $item->subCategory->getTranslation('name', 'ar') : $item->subCategory->getTranslation('name', 'en'),
                'is_in_goodlist' => array_key_exists($item->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$item->id] ?? null,
            ];
        });

        // Return the paginated data along with pagination metadata
        return $this->successResponse([
            'data' => $data,
            'pagination' => [
                'current_page' => $products->currentPage(),
                'total_pages' => $products->lastPage(),
                'total_items' => $products->total(),
                'per_page' => $products->perPage(),
            ]
        ], 200, "Successfully retrieved all products");
    }
    
     // Search function
public function search(Request $request)
{
    $locale = app()->getLocale();
    $searchTerm = $request->input('search');

    if (empty($searchTerm)) {
        return $this->errorResponse(null, 400, "Search term is required");
    }

    $products = Product::query()
        ->where('quantity', '>', 0)
        ->where(function ($query) use ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('price', 'like', '%' . $searchTerm . '%'); // 👈 Add this line
        })
        ->orderByDesc('created_at')
        ->get();

    $userGoodList = GoodList::where('user_id', Auth::id())
        ->where('item_type', 'products')
        ->get();

    $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

    $data = $products->map(function ($item) use ($locale, $userGoodListMap) {
        return [
            'id' => $item->id,
            'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
            'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
            'image' => $item->image,
            'image1' => $item->image1,
            'image2' => $item->image2,
            'normalPrice' => $item->normalPrice,
            'discount' => $item->discount,
            'tax' => $item->tax,
            'price' => $item->price,
            'city' => $locale == 'ar' ? $item->city->name_ar : $item->city->name_en,
            'quantity' => $item->quantity,
            'seller_id' => $item->seller_id,
            'category' => $locale == 'ar' ? $item->category->getTranslation('name', 'ar') : $item->category->getTranslation('name', 'en'),
            'sub_category' => $locale == 'ar' ? $item->subCategory->getTranslation('name', 'ar') : $item->subCategory->getTranslation('name', 'en'),
            'is_in_goodlist' => array_key_exists($item->id, $userGoodListMap),
            'goodlist_id' => $userGoodListMap[$item->id] ?? null,
        ];
    });

    return $this->successResponse($data, 200, "Successfully retrieved search results");
}

}
