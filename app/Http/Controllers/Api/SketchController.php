<?php

namespace App\Http\Controllers\Api;

use App\Models\Sketch;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\SketchResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\SketchCollection;
use App\Http\Requests\SketchStoreRequest;
use App\Http\Requests\SketchUpdateRequest;
use App\Traits\ResponseTrait;
use App\Models\GoodList;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SketchController extends Controller
{
    use ResponseTrait;


public function index(Request $request)
{
    try {
        $locale = app()->getLocale();
        Log::info('Fetching sketches with locale: ' . $locale);

        // Authorize the action (view any sketches)
        //$this->authorize('view-any', Sketch::class);
        Log::info('Authorization successful for viewing sketches.');

        // Fetch the search term from the request
        $search = $request->get('search', '');
        Log::info('Search term: ' . ($search ?: 'None'));

        // Fetch paginated sketches based on search criteria (15 items per page by default)
        $sketches = Sketch::query()
            ->when($search, function ($query, $search) {
                $query->where('name->en', 'like', "%{$search}%")
                      ->orWhere('name->ar', 'like', "%{$search}%")
                      ->orWhere('description->en', 'like', "%{$search}%")
                      ->orWhere('description->ar', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(15);
        Log::info('Sketches fetched successfully', ['count' => $sketches->total()]);

        // Fetch the user's GoodList for sketches
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'sketchs')
            ->get();
        Log::info('User GoodList fetched successfully', [
    'user_id' => Auth::id(),
    'goodlist_count' => $userGoodList->count(),
    'userGoodList' => $userGoodList->toArray(),
]);


        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Transform the paginated data
        $data = $sketches->getCollection()->map(function ($sketch) use ($locale, $userGoodListMap) {
            return [
                'id' => $sketch->id,
                'name' => $sketch->getTranslation('name', $locale, false) ?? $sketch->getTranslation('name', 'en'),
                'description' => $sketch->getTranslation('description', $locale, false) ?? $sketch->getTranslation('description', 'en'),
                'price' => $sketch->price,
                'image' => $sketch->image,
                'image1' => $sketch->image1,
                'image2' => $sketch->image2,
                'image3' => $sketch->image3,
                'is_in_goodlist' => array_key_exists($sketch->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$sketch->id] ?? null,
                'user_id' => Auth::id(),
            ];
        });
        Log::info('Sketch data transformed successfully', ['count' => $data->count()]);

        // Prepare the paginated response with custom formatting
        return response()->json([
            'data' => $data,
            'links' => [
                'first' => $sketches->url(1),
                'last' => $sketches->url($sketches->lastPage()),
                'prev' => $sketches->previousPageUrl(),
                'next' => $sketches->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $sketches->currentPage(),
                'from' => $sketches->firstItem(),
                'last_page' => $sketches->lastPage(),
                'links' => $sketches->linkCollection()->toArray(),
                'path' => $sketches->path(),
                'per_page' => $sketches->perPage(),
                'to' => $sketches->lastItem(),
                'total' => $sketches->total(),
            ],
        ]);
    } catch (\Exception $e) {
        // Log the error
        Log::error('Error occurred while fetching sketches', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        // Return an error message in Arabic
        return response()->json(['error' => 'حدث خطأ أثناء جلب الرسومات'], 500);
    }
}




    public function show($id)
    {
        $locale = app()->getLocale();

        // Find the Sketch by ID
        $sketch = Sketch::find($id);

        // Check if the Sketch exists
        if (!$sketch) {
            return $this->errorResponse("Sketch not found", 404);
        }

        // Transform the Sketch data
        $data = [
            'id' => $sketch->id,
            'name' => $sketch->getTranslation('name', $locale, false) ?? $sketch->getTranslation('name', 'en'),
            'description' => $sketch->getTranslation('description', $locale, false) ?? $sketch->getTranslation('description', 'en'),
            'price' => $sketch->price,

                'image' => url($sketch->image),
                'image1' => url($sketch->image1),
                'image2' => url($sketch->image2),
                'image3' => url($sketch->image3),

        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the Sketch");
    }

    public function store(SketchStoreRequest $request): SketchResource
    {

        //$this->authorize('create', Sketch::class);

        $validated = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/Sketch'), $fileName);
            $validated['image'] = 'images/Sketch/' . $fileName;
        }

        $sketch = Sketch::create($validated);



        return new SketchResource($sketch);
    }



    public function update(SketchUpdateRequest $request, Sketch $sketch): SketchResource
    {
       //$this->authorize('update', $sketch);

        $validated = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete the old image
            if ($sketch->image) {
                $oldImagePath = public_path($sketch->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image in 'public/images/Sketch'
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/Sketch'), $fileName);
            $validated['image'] = 'images/Sketch/' . $fileName;
        }

        $sketch->update($validated);

        return new SketchResource($sketch);
    }

    public function destroy(Request $request, Sketch $sketch): Response
    {
       //$this->authorize('delete', $sketch);

        if ($sketch->image) {
            $imagePath = public_path($sketch->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $sketch->delete();


        return response()->noContent();
    }
}
