<?php

// app/Http/Controllers/Api/DesignAndSketchController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Preferable;
use App\Models\SketchAndDesign;

use App\Models\DesignAndSketch;
use App\Models\Design;
use App\Models\Sketch;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\File; // Import the File facade
class DesignAndSketchController extends Controller
{
    // Display a listing of the resource
//   public function index(Request $request)
// {
//     try {
//         // Authorize the view for Preferable entries
//         //$this->authorize('view-any', Preferable::class);

//         // Retrieve DesignAndSketch entries for the authenticated user with pagination
//         $designs = DesignAndSketch::where('user_id', Auth::id())
//             ->latest()
//             ->paginate();

//         // Retrieve SketchAndDesign entries for the authenticated user with pagination
//         $sketches = SketchAndDesign::where('user_id', Auth::id())
//             ->latest()
//             ->paginate();

//         // Retrieve Preferable entries with pagination and ensure proper authorization
//         $preferables = Preferable::latest()->paginate();

//         // Log the fetched data
//         \Log::info('Designs, Sketches, and Preferables fetched for user: ' . Auth::id(), [
//             'designs' => $designs->toArray(),
//             'sketches' => $sketches->toArray(),
//             'preferables' => $preferables->toArray()
//         ]);

//         // Combine results into a single JSON response
//         return response()->json([
//             'designs' => $designs,
//             'sketches' => $sketches,
//             'preferables' => $preferables,
//         ], 200);
//     } catch (\Exception $e) {
//         \Log::error('Error fetching data: ' . $e->getMessage());

//         // Handle exception and return an error response
//         return response()->json(['error' => 'Failed to retrieve data'], 500);
//     }
// }
public function index(Request $request)
{
    try {
        // Authorize the view for Preferable entries
        //$this->authorize('view-any', Preferable::class);

        // Retrieve paginated data for the authenticated user
        $designAndSketches = DesignAndSketch::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        $sketchAndDesigns = SketchAndDesign::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        $preferables = Preferable::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        // Map the data to have the same structure
          $designs = [
                  'current_page' => $designAndSketches->currentPage(),
            'data' => $designAndSketches->getCollection()->map(function ($item) {
                // Retrieve the related Design record by design_id
                $design = Design::find($item->design_id);

                return [
                    'id' => $item->id,
                    'type' => 'DesignAndSketch',
                    'name' => $design ? $design->name : 'N/A',
                    'description' => $item->description,
                    'orderNumber' => $item->orderNumber,
                    'status' => $item->status,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $item->updated_at->format('Y-m-d H:i:s'),
                ];
            })
        ];
        $sketches = [
            'current_page' => $sketchAndDesigns->currentPage(),
            'data' => $sketchAndDesigns->getCollection()->map(function ($item) {
                    $sketche = Sketch::find($item->sketch_id);

                return [
                    'id' => $item->id,
                    'type' => 'SketchAndDesign',
                    'name' => $sketche ? $sketche->name : 'N/A',
                    'description' => $item->description,
                    'orderNumber' => $item->orderNumber,
                    'status' => $item->status,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $item->updated_at->format('Y-m-d H:i:s'),
                ];
            })
        ];

        $preferables = [
            'current_page' => $preferables->currentPage(),
            'data' => $preferables->getCollection()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => 'Preferable',
                    'description' => $item->description,
                    'orderNumber' => $item->orderNumber,
                    'status' => $item->status,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $item->updated_at->format('Y-m-d H:i:s'),
                ];
            })
        ];

        // Combine results into a single JSON response
        return response()->json([
            'designs' => $designs,
            'sketches' => $sketches,
            'preferables' => $preferables,
        ], 200);
    } catch (\Exception $e) {
        \Log::error('Error fetching data: ' . $e->getMessage(), ['exception' => $e]);

        // Return the specific error message for debugging
        return response()->json(['error' => 'فشل في استرجاع البيانات'], 500);
    }
}


// public function index(Request $request)
// {
//     try {
//         // Authorize the view for Preferable entries
//         //$this->authorize('view-any', Preferable::class);

//         // Retrieve Design entries for the authenticated user by checking related DesignAndSketch entries
//         $designs = Design::whereHas('designAndSketches', function ($query) {
//                 $query->where('user_id', Auth::id());
//             })
//             ->latest()
//             ->paginate();

//         // Retrieve Sketch entries for the authenticated user by checking related SketchAndDesign entries
//         $sketches = Sketch::whereHas('sketchAndDesigns', function ($query) {
//                 $query->where('user_id', Auth::id());
//             })
//             ->latest()
//             ->paginate();

//         // Retrieve Preferable entries with pagination
//         $preferables = Preferable::latest()->paginate();

//         // Log the fetched data
//         \Log::info('Designs, Sketches, and Preferables fetched for user: ' . Auth::id(), [
//             'designs' => $designs->toArray(),
//             'sketches' => $sketches->toArray(),
//             'preferables' => $preferables->toArray()
//         ]);

//         // Combine results into a single JSON response
//         return response()->json([
//             'designs' => $designs,
//             'sketches' => $sketches,
//             'preferables' => $preferables,
//         ], 200);
//     } catch (\Exception $e) {
//     \Log::error('Error fetching data: ' . $e->getMessage(), ['exception' => $e]);

//     // Return the specific error message for debugging (optional)
//     return response()->json(['error' => $e->getMessage()], 500);
// }

// }
public function store(Request $request)
{
    // Step 1: Validate the incoming request
    $validatedData = $request->validate([
        'design_id' => 'required|integer',           // design_id is required and must be an integer
        'description' => 'string|nullable',          // description is a string and can be nullable (optional)
        'orderNumber' => 'required|string|unique:design_and_sketches,orderNumber', // Ensure orderNumber is unique in the design_and_sketches table
        'status' => 'string|nullable',               // status is a string and can be nullable (optional)
        'user_id' => 'integer|exists:users,id',      // user_id is required, must exist in users table
    ]);

    $user = Auth::user(); // Alternatively, use auth()->user();

    // Step 2: Check if the order number is already used
    $existingOrder = DesignAndSketch::where('orderNumber', $validatedData['orderNumber'])->first();
    if ($existingOrder) {
            return response()->json(['message' => 'يرجى إلغاء التصميم السابق لهذا الطلب'], 400);
    }

    // Step 3: Set default values for description and status if they are not provided
    $validatedData['description'] = $validatedData['description'] ?? 'no_description';
    $validatedData['status'] = $validatedData['status'] ?? 'pending';
    $validatedData['user_id'] = $user->id; // Automatically set the authenticated user's ID

    // Step 4: Create a new record in the DesignAndSketch model with the validated data
    $designAndSketch = DesignAndSketch::create($validatedData);

    // Step 5: Return a JSON response with a success message and the created resource
    return response()->json([
        'message' => 'تم إنشاء التصميم   بنجاح',
        'data' => $designAndSketch
    ], 201);  // HTTP status code 201 indicates the resource was created successfully
}

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {

      $validatedData = $request->validate([
            'design_id' => 'required|integer',
            'description' => 'required|string',
            'orderNumber' => 'required|string',
            'status' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $designAndSketch = DesignAndSketch::find($id);
        $designAndSketch->update($validatedData);



            return response()->json(['message' => 'Design and Sketch updated successfully', 'data' => $designAndSketch], 200);
        }



    // Remove the specified resource from storage
    public function destroy($id)
    {
        $designAndSketch = DesignAndSketch::find($id);

        if ($designAndSketch) {
            $designAndSketch->delete();

            return response()->json(['message' => 'تم حذف التصميم بنجاح'], 200);
        }

        return response()->json(['message' => 'التصميم غير موجود'], 404);
    }
}
