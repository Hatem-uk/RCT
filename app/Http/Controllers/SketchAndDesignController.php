<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SketchAndDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; // Import the File facade

class SketchAndDesignController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $sketchAndDesigns = SketchAndDesign::paginate(25);
        return view('sketchanddesign.index', compact('sketchAndDesigns'));
    }

    // Show the form for creating a new resource.
    public function create()
    {
        return view('sketchanddesign.create');
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'design_id' => 'integer',
            'description' => 'string',
            'orderNumber' => 'required|string',
            'status' => 'string',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $sketchAndDesign = new SketchAndDesign();
        $sketchAndDesign->user_id = Auth::id();
        $sketchAndDesign->design_id = $request->input('design_id');
        $sketchAndDesign->description = $request->input('description', 'No_description');
        $sketchAndDesign->orderNumber = $request->input('orderNumber');
        $sketchAndDesign->status = $request->input('status', 'pending');
        $sketchAndDesign->save();

        return redirect()->route('sketchanddesign.index')->with('success', 'Sketch and Design created successfully');
    }

    // Display the specified resource.
    public function show($id)
    {
        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        return view('sketchanddesign.show', compact('sketchAndDesign'));
    }

    // Show the form for editing the specified resource.
    public function edit($id)
    {
        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        return view('sketchanddesign.edit', compact('sketchAndDesign'));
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

        return redirect()->route('sketchanddesign.index')->with('success', 'Sketch and Design updated successfully');
    }

    // Remove the specified resource from storage.
    public function destroy($id)
    {
        $sketchAndDesign = SketchAndDesign::findOrFail($id);
        $sketchAndDesign->delete();

        return redirect()->route('sketchanddesign.index')->with('success', 'Sketch and Design deleted successfully');
    }
}
