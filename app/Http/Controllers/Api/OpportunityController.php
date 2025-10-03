<?php

namespace App\Http\Controllers\Api;

use App\Models\Opportunity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Traits\ResponseTrait;
use App\Models\GoodList;
use Illuminate\Support\Facades\Auth;
class OpportunityController extends Controller
{
    /**
     * Display a listing of opportunities.
     *
     * @return \Illuminate\Http\Response
     */
    use ResponseTrait;

public function index(Request $request)
{
    try {
        $locale = app()->getLocale();

        
        // Fetch the search term from the request
        $search = $request->get('search', '');

        // Fetch paginated opportunities based on search criteria (10 items per page by default)
        $opportunities = Opportunity::query()
            ->when($search, function ($query, $search) {
                $query->where('name->en', 'like', "%{$search}%")
                      ->orWhere('name->ar', 'like', "%{$search}%")
                      ->orWhere('description->en', 'like', "%{$search}%")
                      ->orWhere('description->ar', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(10);

        // Fetch the user's GoodList for opportunities
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'opportunity')
            ->get();

        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Transform the data
        $data = $opportunities->getCollection()->map(function ($opportunity) use ($locale, $userGoodListMap) {
            return [
                'id' => $opportunity->id,
                'name' => $opportunity->getTranslation('name', $locale, false) ?? $opportunity->getTranslation('name', 'en'),
                'description' => $opportunity->getTranslation('description', $locale, false) ?? $opportunity->getTranslation('description', 'en'),
                'location' => $opportunity->getTranslation('location', $locale, false) ?? $opportunity->getTranslation('location', 'en'),
                'total_price' => $opportunity->total_price,
                'opportunity_price' => $opportunity->opportunity_price,
                'percent_number' => $opportunity->percent_number,
                'opportunity_count' => $opportunity->opportunity_count,
                'number_time' => $opportunity->number_time,
                'user_id' => $opportunity->user_id,
                'image1' => $opportunity->image1,
                'image2' => $opportunity->image2,
                'image3' => $opportunity->image3,
                'image4' => $opportunity->image4,
                'is_in_goodlist' => array_key_exists($opportunity->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$opportunity->id] ?? null,
                'current_user_id' => Auth::id(), // Added to include the current user's ID
            ];
        });

        // Prepare the paginated response with custom formatting
        return response()->json([
            'data' => $data,
            'links' => [
                'first' => $opportunities->url(1),
                'last' => $opportunities->url($opportunities->lastPage()),
                'prev' => $opportunities->previousPageUrl(),
                'next' => $opportunities->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $opportunities->currentPage(),
                'from' => $opportunities->firstItem(),
                'last_page' => $opportunities->lastPage(),
                'links' => $opportunities->linkCollection()->toArray(),
                'path' => $opportunities->path(),
                'per_page' => $opportunities->perPage(),
                'to' => $opportunities->lastItem(),
                'total' => $opportunities->total(),
            ],
        ]);
    } catch (\Exception $e) {
        // Log the error and return an error message in Arabic
        Log::error('Error fetching opportunities: ' . $e->getMessage());
        return response()->json(['error' => 'حدث خطأ أثناء جلب الفرص'], 500);
    }
}

    public function show($id)
    {
        $locale = app()->getLocale();

        // Find the opportunity by ID
        $opportunity = Opportunity::find($id);

        // Check if the opportunity exists
        if (!$opportunity) {
            return $this->errorResponse("Opportunity not found", 404);
        }

        // Transform the opportunity data
        $data = [
            'id' => $opportunity->id,
            'name' => $opportunity->getTranslation('name', $locale, false) ?? $opportunity->getTranslation('name', 'en'),
            'description' => $opportunity->getTranslation('description', $locale, false) ?? $opportunity->getTranslation('description', 'en'),
            'location' => $opportunity->getTranslation('location', $locale, false) ?? $opportunity->getTranslation('location', 'en'),
            'total_price' => $opportunity->total_price,
            'opportunity_price' => $opportunity->opportunity_price,
            'percent_number' => $opportunity->percent_number,
            'opportunity_count' => $opportunity->opportunity_count,
            'number_time' => $opportunity->number_time,
            'user_id' => $opportunity->user_id,
            
                'image1' => $opportunity->image1,
                'image2' => $opportunity->image2,
                'image3' => $opportunity->image3,
                'image4' => $opportunity->image4,
            
        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the opportunity");
    }


    /**
     * Store a newly created opportunity.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',

            'image1' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'location' => 'required|string',
            'total_price' => 'required|numeric',
            'opportunity_price' => 'required|numeric',
            'percent_number' => 'required|numeric',
            'number_time' => 'required|integer',
            'opportunity_count' => 'required|integer',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'فشل التحقق من الصحة',
                'messages' => $validator->errors(),
            ], 422);
        }

        // Upload images
        $imagePaths = [];
        try {
            foreach (['image1', 'image2', 'image3', 'image4'] as $image) {
                if ($request->hasFile($image) && $request->file($image)->isValid()) {
                    $uploadedFile = $request->file($image);
                    $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move(public_path('images'), $imageName);
                    $imagePaths[$image] = 'images/' . $imageName;
                }
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطأ في تحميل الملفات', 'message' => $e->getMessage()], 400);
        }

        // Create opportunity
        $data = array_merge($request->all(), $imagePaths);
        $opportunity = Opportunity::create($data);

        return response()->json([
            'message' => 'تم إنشاء الفرصة بنجاح.',
            'opportunity' => $opportunity,
        ], 201);
    }

    /**
     * Update the specified opportunity.
     *
     * @param \Illuminate\Http\Request $request
     * @param Opportunity $opportunity
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Opportunity $opportunity)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',

            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            'location' => 'required|string',
            'total_price' => 'required|numeric',
            'opportunity_price' => 'required|numeric',
            'percent_number' => 'required|numeric',
            'number_time' => 'required|integer',
            'opportunity_count' => 'required|integer',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'فشل التحقق من الصحة',
                'messages' => $validator->errors(),
            ], 422);
        }

        // Update images if provided
        $imagePaths = [];
        try {
            foreach (['image1', 'image2', 'image3', 'image4'] as $image) {
                if ($request->hasFile($image) && $request->file($image)->isValid()) {
                    $uploadedFile = $request->file($image);
                    $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move(public_path('images'), $imageName);
                    $imagePaths[$image] = 'images/' . $imageName;
                }
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطأ في تحميل الملفات', 'message' => $e->getMessage()], 400);
        }

        // Update opportunity data
        $opportunity->update(array_merge($request->all(), $imagePaths));

        return response()->json([
            'message' => 'تم تحديث الفرصة بنجاح.',
            'opportunity' => $opportunity,
        ], 200);
    }

    /**
     * Remove the specified opportunity.
     *
     * @param Opportunity $opportunity
     * @return \Illuminate\Http\Response
     */
    public function destroy(Opportunity $opportunity)
    {
        $opportunity->delete();
        return response()->json([
            'message' => 'تم حذف الفرصة بنجاح.',
        ], 200);
    }


}
