<?php

namespace App\Http\Controllers\Api;

use App\Models\Design;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\DesignResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\DesignCollection;
use App\Http\Requests\DesignStoreRequest;
use App\Http\Requests\DesignUpdateRequest;
use App\Traits\ResponseTrait;
use App\Models\GoodList;
use Illuminate\Support\Facades\Auth;

class DesignController extends Controller
{
    use ResponseTrait;
public function index(Request $request)
{
    try {
        $locale = app()->getLocale();

        // Authorize the action (view any designs)
        //$this->authorize('view-any', Design::class);

        // Fetch the search term from the request
        $search = $request->get('search', '');

        // Fetch paginated designs based on search criteria (15 items per page by default)
        $designs = Design::query()
            ->when($search, function ($query, $search) {
                $query->where('name->en', 'like', "%{$search}%")
                      ->orWhere('name->ar', 'like', "%{$search}%")
                      ->orWhere('description->en', 'like', "%{$search}%")
                      ->orWhere('description->ar', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(200);

        // Fetch the user's GoodList for designs
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'designs')
            ->get();

        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Transform the data
        $data = $designs->getCollection()->map(function ($design) use ($locale, $userGoodListMap) {
            return [
                'id' => $design->id,
                'name' => $design->getTranslation('name', $locale, false) ?? $design->getTranslation('name', 'en'),
                'description' => $design->getTranslation('description', $locale, false) ?? $design->getTranslation('description', 'en'),
                'price' => $design->price,
                'image' => $design->image,
                'image1' => $design->image1,
                'image2' => $design->image2,
                'image3' => $design->image3,
                'is_in_goodlist' => array_key_exists($design->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$design->id] ?? null,
                'user_id' => Auth::id(),
            ];
        });

        // Prepare the paginated response with custom formatting
        return response()->json([
            'data' => $data,
            'links' => [
                'first' => $designs->url(1),
                'last' => $designs->url($designs->lastPage()),
                'prev' => $designs->previousPageUrl(),
                'next' => $designs->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $designs->currentPage(),
                'from' => $designs->firstItem(),
                'last_page' => $designs->lastPage(),
                'links' => $designs->linkCollection()->toArray(),
                'path' => $designs->path(),
                'per_page' => $designs->perPage(),
                'to' => $designs->lastItem(),
                'total' => $designs->total(),
            ],
        ]);
    } catch (\Exception $e) {
        // Return an error message in Arabic
        return response()->json(['error' => 'حدث خطأ أثناء جلب التصاميم'], 500);
    }
}



    public function store(DesignStoreRequest $request): DesignResource
    {
        //$this->authorize('create', Design::class);

        $validated = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/design'), $fileName);
            $validated['image'] = 'images/design/' . $fileName;
        }

        $design = Design::create($validated);

        return new DesignResource($design);
    }

    public function show($id)
    {
        $locale = app()->getLocale();

        // Find the Design by ID
        $design = Design::find($id);

        // Check if the Design exists
        if (!$design) {
            return $this->errorResponse("Design not found", 404);
        }

        // Transform the Design data
        $data = [
            'id' => $design->id,
            'name' => $design->getTranslation('name', $locale, false) ?? $design->getTranslation('name', 'en'),
            'description' => $design->getTranslation('description', $locale, false) ?? $design->getTranslation('description', 'en'),
            'price' => $design->price,

                'image' => url($design->image),
                'image1' => url($design->image1),
                'image2' => url($design->image2),
                'image3' => url($design->image3),

        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the Design");
    }


    public function update(
        DesignUpdateRequest $request,
        Design $design
    ): DesignResource {
        //$this->authorize('update', $design);

        $validated = $request->validated();

         if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete the old image
            if ($design->image) {
                $oldImagePath = public_path($design->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image in 'public/images/design'
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/design'), $fileName);
            $validated['image'] = 'images/design/' . $fileName;
        }

        $design->update($validated);

        return new DesignResource($design);
    }

    public function destroy(Request $request, Design $design): Response
    {
        //$this->authorize('delete', $design);

        if ($design->image) {
            $imagePath = public_path($design->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }


        $design->delete();

        return response()->noContent();
    }
}
