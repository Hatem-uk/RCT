<?php

namespace App\Http\Controllers;

use App\Models\ResidentialBuilding;
use Illuminate\Http\Request;

class ResidentialBuildingController extends Controller
{
    // Display a listing of the residential buildings.
    public function index()
    {
        $buildings = ResidentialBuilding::paginate(25);
        return view('app.complexes.index', compact('buildings'));
    }

    // Show the form for creating a new residential building.
    public function create()
    {
        return view('app.complexes.create');
    }

    // Store a newly created residential building in the database.
    public function store(Request $request)
    {
        $request->validate([
            'first_percentage' => 'required|numeric',
            'second_percentage' => 'required|numeric',
            'last_percentage' => 'required|numeric',
        ]);

        ResidentialBuilding::create($request->all());
        return redirect()->route('complexes.index')->with('success', 'Building created successfully.');
    }

    // Display the specified residential building.
    public function show($id)
    {
     $building = ResidentialBuilding::findOrFail($id);

        return view('app.complexes.show', compact('building'));
    }

    // Show the form for editing the specified residential building.
  public function edit($id)
{
            $building = ResidentialBuilding::findOrFail($id);

    return view('app.complexes.edit', compact('building'));
}


    // Update the specified residential building in the database.
    public function update(Request $request, $id)
    {
        $request->validate([
            'first_percentage' => 'required|numeric',
            'second_percentage' => 'required|numeric',
            'last_percentage' => 'required|numeric',
        ]);
   $building = ResidentialBuilding::findOrFail($id);
        $building->update($request->all());


        return redirect()->route('complexes.index')->with('success', 'Building updated successfully.');
    }

    // Remove the specified residential building from the database.
      public function destroy($id)
    {
        // Find the house by ID
        $building = ResidentialBuilding::find($id);
 if (!$building) {
            return redirect()->back()->with('alert', ['type' => 'error', 'message' => 'House not found.']);
        }
                $building->delete();

        return redirect()->route('complexes.index')->with('success', 'Building deleted successfully.');
    }
}
