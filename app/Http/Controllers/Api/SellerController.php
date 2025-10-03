<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\GoodList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        Log::info("== Start Fetching Approved Sellers ==");

        $locale = app()->getLocale();
        $userId = Auth::id();

        Log::info("Received request", [
            'user_id' => $userId,
            'locale' => $locale
        ]);

        Log::info("Querying the database for approved sellers...");

        $sellers = Seller::with([
            'categories' => function ($query) {
                $query->where('status', 1);
            },
            'categories.subCategories' => function ($query) {
                $query->where('status', 1);
            },
            'city'
        ])
        ->where('status', 'approved')
        ->get();

        Log::info("Approved sellers fetched", ['count' => $sellers->count()]);

        // Get good lists if user is logged in
        $sellerGoodList = [];
        if ($userId) {
            $sellerGoodList = GoodList::where('user_id', $userId)
                ->where('item_type', 'sellers')
                ->pluck('id', 'item_id');
        }

        $sellers->transform(function ($seller) use ($locale, $sellerGoodList) {
            Log::info("Transforming seller", ['seller_id' => $seller->id, 'name' => $seller->name]);

            return [
                'id' => $seller->id,
                'name' => $seller->name,
                'email' => $seller->email,
                'logo' => url($seller->logo),
                'website' => $seller->website,
                'id_card' => $seller->id_card,
                'commercial_register' => url($seller->commercial_register),
                'tax_certificate' => url($seller->tax_certificate),
                'phone' => $seller->phone,
                'bank_account_number' => $seller->bank_account_number,
                'neighborhood' => $seller->neighborhood,
                'city' => $locale == 'ar' ? optional($seller->city)->name_ar : optional($seller->city)->name_en,
                'is_in_goodlist' => isset($sellerGoodList[$seller->id]),
                'goodlist_id' => $sellerGoodList[$seller->id] ?? null,
                'categories' => $seller->categories->map(function ($category) use ($locale) {
                    Log::info("Processing category", ['category_id' => $category->id]);

                    return [
                        'id' => $category->id,
                        'name' => $category->getTranslation('name', $locale),
                        'description' => $category->getTranslation('description', $locale),
                        'image' => url($category->image),
                        'subcategories' => $category->subCategories
                            ->filter(function ($sub) {
                                return $sub->products->where('quantity', '>', 0)->isNotEmpty();
                            })
                            ->map(function ($sub) use ($locale) {
                                Log::info("Processing subcategory", [
                                    'subcategory_id' => $sub->id,
                                    'name' => $sub->getTranslation('name', $locale)
                                ]);

                                return [
                                    'id' => $sub->id,
                                    'name' => $sub->getTranslation('name', $locale),
                                    'description' => $sub->getTranslation('description', $locale),
                                    'image' => url($sub->image),
                                    'category_id' => $sub->category_id,
                                ];
                            })
                            ->values() // ✅ Ensure subcategories are returned as plain array
                    ];
                })->values() // Optional: clean up numeric keys in categories too
            ];
        });

        Log::info("Successfully transformed all seller data");

        return response()->json([
            'success' => true,
            'data' => $sellers,
            'message' => "Successfully retrieved approved sellers"
        ], 200);
    }
}
