<?php
// app/Http/Controllers/DesignAndSketchController.php

namespace App\Http\Controllers;

use App\Models\DesignAndSketch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import the Auth facade

class DesignAndSketchController extends Controller
{
    public function index()
    {
        $designAndSketches = DesignAndSketch::paginate(25);;
        return view('designAndSketches.index', compact('designAndSketches'));
    }

    public function create()
    {
        return view('designAndSketches.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'description' => 'required|string|max:255',
        'orderNumber' => 'required|integer',
    ]);

    // Check if a user is authenticated and assign the user_id
    $designAndSketch = DesignAndSketch::create([
        'description' => $validated['description'],
        'orderNumber' => $validated['orderNumber'],
        'status' => 'pending', // Default status
        'user_id' => auth()->id(), // Store the authenticated user ID
    ]);
    dd($designAndSketch);  // This should output the user ID

    return redirect()->route('designAndSketches.index')->with('success', 'Design and Sketch created successfully');
}

    public function show(DesignAndSketch $designAndSketch)
    {
        return view('designAndSketches.show', compact('designAndSketch'));
    }

    public function edit(DesignAndSketch $designAndSketch)
    {
        return view('designAndSketches.edit', compact('designAndSketch'));
    }

    public function update(Request $request, DesignAndSketch $designAndSketch)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'orderNumber' => 'required|integer',
            'status' => 'required|string',
        ]);

        $designAndSketch->update($request->all());

        return redirect()->route('designAndSketches.index')->with('success', 'Design and Sketch updated successfully.');
    }

    public function destroy(DesignAndSketch $designAndSketch)
    {
        $designAndSketch->delete();

        return redirect()->route('designAndSketches.index')->with('success', 'Design and Sketch deleted successfully.');
    }
}
