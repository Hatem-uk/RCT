<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SketchAndDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\File; // Import the File facade
class SketchAndDesignController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $sketchAndDesigns = SketchAndDesign::all();
        return response()->json($sketchAndDesigns, 200);
    }

    // Store a newly created resource in storage.
  public function store(Request $request)
{
    $validatedData = $request->validate([
        'sketch_id' => 'integer|nullable',
        'type' => 'string',
        'description' => 'string|nullable',
        'orderNumber' => 'required|string',
        'status' => 'string|nullable',
        'user_id' => 'integer|exists:users,id',
    ]);

    $user = Auth::user(); // Alternatively, use auth()->user();

    // Check if the order number is already used
    $existingOrder = SketchAndDesign::where('orderNumber', $validatedData['orderNumber'])->first();
    if ($existingOrder) {
            return response()->json(['message' => 'يرجى إلغاء المخطط السابق لهذا الطلب'], 400);
    }

    // Create new SketchAndDesign record
    $sketchAndDesign = new SketchAndDesign();
    $sketchAndDesign->user_id = $user->id; // Get authenticated user ID
    $sketchAndDesign->sketch_id = $request->input('sketch_id');
    $sketchAndDesign->type = 'sketch_and_designs';
    $sketchAndDesign->description = $request->input('description', 'No_description'); // Default to 'No_description'
    $sketchAndDesign->orderNumber = $request->input('orderNumber');
    $sketchAndDesign->status = $request->input('status', 'pending'); // Default to 'pending'
    $sketchAndDesign->save();

    return response()->json([
        'message' => 'تم إنشاء الرسم والتصميم بنجاح',
        'data' => $sketchAndDesign
    ], 201); // HTTP status code 201 for created resource
}


    // Display the specified resource.
    public function show($id)
    {
        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        return response()->json($sketchAndDesign, 200);
    }

    // Update the specified resource in storage.
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'design_id' => 'required|integer',
            'description' => 'required|string',
            'orderNumber' => 'required|string',
            'status' => 'required|string',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        $sketchAndDesign->update($validatedData);

        return response()->json(['message' => 'Sketch and Design updated successfully', 'data' => $sketchAndDesign], 200);
    }

    // Remove the specified resource from storage.
    public function destroy($id)
    {
        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        $sketchAndDesign->delete();

        return response()->json(['message' => 'Sketch and Design deleted successfully'], 200);
    }
}
