<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WhoWeAre;
use Illuminate\Http\Request;
use App\Traits\ResponseTrait;

class WhoWeAreController extends Controller
{
        use ResponseTrait;

    // Return a list of all records
  public function index()
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Fetch all records of WhoWeAre
        $whoWeAreItems = WhoWeAre::orderByDesc('created_at')->get();

        // Transform the data
        $data = $whoWeAreItems->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                 'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        // Return success response
        return response()->json(['data' => $data], 200);
    } catch (\Exception $ex) {
        \Log::error('Error fetching WhoWeAre items:', ['error' => $ex->getMessage()]);
        return response()->json(['error' => 'فشل في استرجاع البيانات'], 500);
    }
}

   public function show($id)
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Find the record by ID
        $whoWeAre = WhoWeAre::findOrFail($id);

        // Transform the data
        $data = [
            'id' => $whoWeAre->id,
            'description' => $whoWeAre->getTranslation('description', $locale, false) ?? $whoWeAre->getTranslation('description', 'en'),
             'created_at' => $whoWeAre->created_at->format('Y-m-d H:i:s'),
        ];

        // Return success response
        return response()->json(['data' => $data], 200);
    } catch (\Exception $ex) {
        \Log::error('Error fetching WhoWeAre item:', ['error' => $ex->getMessage()]);
        return response()->json(['error' => 'فشل في استرجاع البيانات'], 500);
    }
}


    // Store a new record
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $whoWeAre = new WhoWeAre();
        $whoWeAre->title = $request->title;
        $whoWeAre->description = $request->description;

        if ($request->hasFile('image')) {
            $whoWeAre->image = $request->file('image')->store('images', 'public');
        }

        $whoWeAre->save();

        return response()->json($whoWeAre, 201);
    }

    // Update an existing record
    public function update(Request $request, $id)
    {
        $whoWeAre = WhoWeAre::find($id);

        if (!$whoWeAre) {
            return response()->json(['message' => 'Who We Are not found'], 404);
        }

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $whoWeAre->title = $request->title;
        $whoWeAre->description = $request->description;

        if ($request->hasFile('image')) {
            $whoWeAre->image = $request->file('image')->store('images', 'public');
        }

        $whoWeAre->save();

        return response()->json($whoWeAre, 200);
    }

    // Delete a record
    public function destroy($id)
    {
        $whoWeAre = WhoWeAre::find($id);

        if (!$whoWeAre) {
            return response()->json(['message' => 'Who We Are not found'], 404);
        }

        $whoWeAre->delete();

        return response()->json(['message' => 'Who We Are deleted successfully'], 200);
    }
}
