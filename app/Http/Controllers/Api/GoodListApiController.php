<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use App\Models\GoodList;
use App\Models\House;
use App\Models\Design;
use App\Models\Opportunity;
use App\Models\Sketch;

class GoodListApiController extends Controller
{
    /**
     * Show all items in the Good List for the authenticated user.
     */
// public function index()
// {
//     try {
//         // Fetch Good List items for the authenticated user
//         $goodList = GoodList::where('user_id', Auth::id())->get();
//         Log::info('Fetched GoodList: ', $goodList->toArray());

//         if ($goodList->isEmpty()) {
//             return response()->json(['message' => 'No items found in Good List'], 404);
//         }

//         // Initialize arrays for different types
//         $data = [
//             'House' => [],
//             'Design' => [],
//             'Sketch' => [],
//             'Opportunity' => [],
//             'Other' => [],
//         ];

//         // Loop through the GoodList items and classify them based on type
//         foreach ($goodList as $item) {
//             Log::info('GoodList item_type: ' . $item->item_type); // Log item_type

//             // Normalize the item_type to lowercase
//             $itemType = strtolower($item->item_type);

//           if ($itemType == 'houses') {
//     $houses = House::where('id', $item->item_id)->get();
//     Log::info('Fetched Houses: ', $houses->toArray());
//     foreach ($houses as $house) {
//         $house->good_list_id = $item->id; // Add GoodList ID
//         $data['House'][] = $house;
//     }
// } elseif ($itemType == 'designs') {
//     $designs = Design::where('id', $item->item_id)->get();
//     Log::info('Fetched Designs: ', $designs->toArray());
//     foreach ($designs as $design) {
//         $design->good_list_id = $item->id; // Add GoodList ID
//         $data['Design'][] = $design;
//     }
// } elseif ($itemType == 'sketchs') {
//     $sketchs = Sketch::where('id', $item->item_id)->get();
//     Log::info('Fetched Schemas: ', $sketchs->toArray());
//     foreach ($sketchs as $sketch) {
//         $sketch->good_list_id = $item->id; // Add GoodList ID
//         $data['Sketch'][] = $sketch;
//     }
// } elseif ($itemType == 'opportunity') {
//     $opportunities = Opportunity::whereIn('id', $goodList->pluck('item_id')->toArray())->get();
//     Log::info('Fetched Opportunities: ', $opportunities->toArray());
//     foreach ($opportunities as $opportunity) {
//         $opportunity->good_list_id = $item->id; // Add GoodList ID
//         $data['Opportunity'][] = $opportunity;
//     }
// } else {
//     // Add item to 'Other' with GoodList ID if the type does not match any of the cases
//     $item->good_list_id = $item->id;
//     $data['Other'][] = $item;
// }

//         }

//         Log::info('Classified Data: ', $data);
//         return response()->json(['data' => $data], 200);

//     } catch (\Exception $e) {
//         // Log the error and return a 500 response with an error message
//         Log::error('Error fetching Good List: ' . $e->getMessage());
//         return response()->json(['error' => 'Failed to retrieve Good List'], 500);
//     }
// }
public function index()
{
    try {
        $locale = app()->getLocale();

        // Fetch Good List items for the authenticated user
        $goodList = GoodList::where('user_id', Auth::id())->get();
        Log::info('Fetched GoodList: ', $goodList->toArray());

        if ($goodList->isEmpty()) {
            return response()->json(['message' => 'لا توجد عناصر في القائمة المفضلة'], 404);
        }

        // Initialize arrays for different types
        $data = [
            'House' => [],
            'Design' => [],
            'Sketch' => [],
            'Opportunity' => [],
            'Seller' => [],
            'Product' => [],
            'Other' => [],
        ];

        // Group GoodList items by item_type
        $groupedItems = $goodList->groupBy(function ($item) {
            return strtolower($item->item_type);
        });

        // Fetch all related data at once and classify items
        $types = ['houses', 'designs', 'sketchs', 'opportunity', 'sellers', 'products']; // Added sellers and products
        foreach ($types as $type) {
            if ($groupedItems->has($type)) {
                $ids = $groupedItems[$type]->pluck('item_id')->unique();

                // Dynamically resolve the model based on the type
                $model = '\\App\\Models\\' . ucfirst(rtrim($type, 's')); // Handles singular/plural model names
                if (class_exists($model)) {
                    $items = $model::whereIn('id', $ids)->get();

                    foreach ($items as $item) {
                        $matchingGoodList = $groupedItems[$type]->firstWhere('item_id', $item->id);
                        $item->good_list_id = $matchingGoodList->id; // Add GoodList ID

                        if ($type === 'sellers') {
                            // Format seller response like the given example
                            $userGoodListMap = $groupedItems[$type]->pluck('id', 'item_id')->toArray();
                            $data['Seller'][] = [
                                'id' => $item->id,
                                'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
                                'email' => $item->email,
                                'logo' => url($item->logo),
                                'website' => $item->website,
                                'id_card' => $item->id_card,
                                'commercial_register' => url($item->commercial_register),
                                'tax_certificate' => url($item->tax_certificate),
                                'phone' => $item->phone,
                                'bank_account_number' => $item->bank_account_number,
                                'neighborhood' => $item->neighborhood,
                                'city' => $locale == 'ar' ? $item->city->name_ar : $item->city->name_en,
                                'is_in_goodlist' => array_key_exists($item->id, $userGoodListMap),
                                'goodlist_id' => $userGoodListMap[$item->id] ?? null,
                                'categories' => $item->categories->where('status', 1)->map(function ($category) use ($locale) {
                                    return [
                                        'id' => $category->id,
                                        'name' => $category->getTranslation('name', $locale, false) ?? $category->getTranslation('name', 'en'),
                                        'description' => $category->getTranslation('description', $locale, false) ?? $category->getTranslation('description', 'en'),
                                        'image' => url($category->image),
                                    ];
                                }),
                            ];
                        } else {
                            $data[ucfirst(rtrim($type, 's'))][] = $item; // Match data key
                        }
                    }
                }
            }
        }

        // Handle items that don't match predefined types
        $definedKeys = array_flip($types); // Converts keys to check quickly
        $otherItems = $goodList->filter(function ($item) use ($definedKeys) {
            return !isset($definedKeys[strtolower($item->item_type)]);
        });

        foreach ($otherItems as $item) {
            $item->good_list_id = $item->id;
            $data['Other'][] = $item;
        }

        Log::info('Classified Data: ', ['data' => $data]);
        return response()->json(['data' => $data], 200);

    } catch (\Exception $e) {
        Log::error('Error fetching Good List: ' . $e->getMessage());
        return response()->json(['error' => 'فشل في استرجاع القائمة المفضلة'], 500);
    }
}



    /**
     * Add a new item to the Good List.
     */
public function store(Request $request)
{
    try {
        // Validate the request
        $validated = $request->validate([
            'type' => 'required|string', // Example: oldBuilding, rawLand
            'item_id' => 'required|integer',
        ]);

        $userId = Auth::user()->id;

        // Optimize with firstOrCreate to reduce query count
        $goodListItem = GoodList::firstOrCreate(
            [
                'user_id' => $userId,
                'item_type' => $validated['type'],
                'item_id' => $validated['item_id'],
            ]
        );

        // Check if the item was newly created or already existed
        if (!$goodListItem->wasRecentlyCreated) {
            return response()->json(['message' => 'العنصر موجود بالفعل في القائمة المفضلة'], 409);
        }

        return response()->json(['message' => 'تمت إضافة العنصر إلى القائمة المفضلة', 'data' => $goodListItem], 201);

    } catch (\Throwable $e) {
        Log::error('Error adding to Good List: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return response()->json(['error' => 'Failed to add to Good List'], 500);
    }
}

    /**
     * Delete an item from the Good List.
     */
    public function destroy($id)
{
    try {
        $deleted = GoodList::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete(); // Directly delete without fetching

        if (!$deleted) {
            return response()->json(['error' => 'العنصر غير موجود في قائمتك المفضلة'], 404);
        }

        return response()->json(['message' => 'تمت إزالة العنصر من القائمة المفضلة بنجاح'], 200);
    } catch (\Throwable $e) {
        Log::error('Error deleting item from Good List: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return response()->json(['error' => 'فشل في حذف العنصر من القائمة المفضلة'], 500);
    }
}

}
