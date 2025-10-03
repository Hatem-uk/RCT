<?php
namespace App\Http\Controllers\Api;

use App\Models\ResidentialBuilding;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;


class ResidentialBuildingController extends Controller
{
    // List all residential buildings
    public function index()
    {
        $buildings = ResidentialBuilding::all();
        return response()->json($buildings);
    }

  
public function store(Request $request)
{
    // Log the incoming request data
    Log::info('Attempting to create a new building with data:', $request->all());

    $request->validate([
        'first_percentage' => 'required|numeric',
        'second_percentage' => 'required|numeric',
        'last_percentage' => 'required|numeric',
    ]);

    // Create the building and log success
    $building = ResidentialBuilding::create($request->all());
    Log::info('Building created successfully', ['building_id' => $building->id]);

    return response()->json(['message' => 'Building created successfully', 'data' => $building], 201);
}


    // Show a single residential building
    public function show($id)
    {
        $building = ResidentialBuilding::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        return response()->json($building);
    }

    // Update a residential building
    public function update(Request $request, $id)
    {
        $building = ResidentialBuilding::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        $request->validate([
            'first_percentage' => 'required|numeric',
            'second_percentage' => 'required|numeric',
            'last_percentage' => 'required|numeric',
        ]);

        $building->update($request->all());
        return response()->json(['message' => 'Building updated successfully', 'data' => $building]);
    }

    // Delete a residential building
    public function destroy($id)
    {
        $building = ResidentialBuilding::find($id);

        if (!$building) {
            return response()->json(['message' => 'Building not found'], 404);
        }

        $building->delete();
        return response()->json(['message' => 'Building deleted successfully']);
    }
}
