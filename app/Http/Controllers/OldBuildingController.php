<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OldBuilding;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Import Log facade for logging

class OldBuildingController extends Controller
{
    public function index()
    {
        $oldBuildings = OldBuilding::paginate(25);
        return view('oldbuilding.index', compact('oldBuildings'));
    }

    public function create()
    {
        return view('oldbuilding.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
                  'identity_number' => 'nullable',
                 'client_birth' => 'nullable',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|string',
            'location' => 'required|string',
            'status' => 'in:pending,approve,refused',
        ]);

        $imagePaths = [];

        if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
            $uploadedFile = $request->file('identity');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/oldbuildings'), $imageName);
            $imagePaths['identity'] = 'images/oldbuildings/' . $imageName;
        }

        if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
            $uploadedFile = $request->file('electronic_instrument');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/oldbuildings'), $imageName);
            $imagePaths['electronic_instrument'] = 'images/oldbuildings/' . $imageName;
        }
 try {
        $oldBuilding = new OldBuilding();
         $oldBuilding->user_id = Auth::id(); // Get authenticated user ID

  $oldBuilding->identity = $imagePaths['identity'] ?? null;
        $oldBuilding->identity_number = $validatedData['identity_number']?? null;
        $oldBuilding->client_birth = $validatedData['client_birth']?? null;
        $oldBuilding->electronic_instrument = $imagePaths['electronic_instrument'] ?? null;
        $oldBuilding->city_name = $validatedData['city_name'];
        $oldBuilding->district_name = $validatedData['district_name'];
        $oldBuilding->price = $validatedData['price']; // Ensure this is passed correctly
        $oldBuilding->location = $validatedData['location'];
        $oldBuilding->status = 'pending'; // Set initial status

        $oldBuilding->save();

                return redirect()->route('oldbuildings.index')->with('success', 'Old Building created successfully!');

    } catch (\Exception $e) {
        Log::error('Raw land Save Error: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to save oldBuilding: ' . $e->getMessage()], 500);
    }


    }

    public function updateStatus(Request $request, $id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        $oldBuilding->status = $request->status;
        $oldBuilding->save();

        return redirect()->route('oldbuildings.index')->with('success', 'Old Building created successfully!');
    }

    public function destroy($id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        $oldBuilding->delete();

        return redirect()->route('oldbuildings.index')->with('success', 'Old Building deleted successfully!');
    }

    public function show($id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        return view('oldbuilding.show', compact('oldBuilding'));
    }
    public function edit($id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        return view('oldbuilding.edit', compact('oldBuilding'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'identity_number' => 'nullable',
            'client_birth' => 'nullable',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|string',
            'location' => 'required|string',
            'status' => 'in:pending,approve,refused',
        ]);

        $oldBuilding = OldBuilding::findOrFail($id);

        $imagePaths = [];

        // Update identity file if present
        if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
            $uploadedFile = $request->file('identity');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/oldbuildings'), $imageName);
            $oldBuilding->identity = 'images/oldbuildings/' . $imageName;
        }

        // Update electronic instrument file if present
        if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
            $uploadedFile = $request->file('electronic_instrument');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/oldbuildings'), $imageName);
            $oldBuilding->electronic_instrument = 'images/oldbuildings/' . $imageName;
        }

        // Update the rest of the fields
        $oldBuilding->identity_number = $validatedData['identity_number'] ?? null;
        $oldBuilding->client_birth = $validatedData['client_birth'] ?? null;
        $oldBuilding->city_name = $validatedData['city_name'];
        $oldBuilding->district_name = $validatedData['district_name'];
        $oldBuilding->price = $validatedData['price'];
        $oldBuilding->location = $validatedData['location'];
        $oldBuilding->status = $request->input('status', 'pending'); // Optional status input

        $oldBuilding->save();

        return redirect()->route('oldbuildings.index')->with('success', 'Old Building updated successfully!');
    }
}
