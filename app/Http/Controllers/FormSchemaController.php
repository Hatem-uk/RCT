<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Import the Request class
use App\Models\Schema; // Import the Schema model
use Illuminate\Support\Facades\Log; // Import Log facade for logging
use Illuminate\Support\Facades\Auth;

class FormSchemaController extends Controller
{
    public function index()
    {
        $schemas = Schema::paginate(25);
        return view('formschema.index', compact('schemas'));
    }

    public function create()
    {
        return view('formschema.create');
    }

    public function store(Request $request) // Use the imported Request class here
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'identity_number' => 'nullable',
            'client_birth' => 'nullable',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'schema' => 'nullable|mimes:jpg,jpeg,png,pdf',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|stringstring',
            'location' => 'required|string',
            'status' => 'in:pending,approve,refused',
        ]);

        $imagePaths = [];
        try {
            Log::info('Handling File Uploads');

            // Upload identity file
            if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
                $uploadedFile = $request->file('identity');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $imagePaths['identity'] = 'images/schemas/' . $imageName;
            } else {
                throw new \Exception('Identity file upload failed or is invalid.');
            }

            // Upload electronic instrument file
            if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
                $uploadedFile = $request->file('electronic_instrument');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $imagePaths['electronic_instrument'] = 'images/schemas/' . $imageName;
            } else {
                throw new \Exception('Electronic instrument file upload failed or is invalid.');
            }

            // Upload schema file
            if ($request->hasFile('schema') && $request->file('schema')->isValid()) {
                $uploadedFile = $request->file('schema');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $imagePaths['schema'] = 'images/schemas/' . $imageName;
            } else {
                throw new \Exception('Schema file upload failed or is invalid.');
            }

            Log::info('File Uploads Successful', $imagePaths);
        } catch (\Exception $e) {
            Log::error('File Upload Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 400);
        }

         try {
        $schema = new Schema();
                 $schema->user_id = Auth::id(); // Get authenticated user ID

        $schema->identity = $imagePaths['identity'];
        $schema->electronic_instrument = $imagePaths['electronic_instrument'];
        $schema->schema = $imagePaths['schema'];
        $schema->identity_number = $request->input('identity_number');
        $schema->client_birth = $request->input('client_birth');
        $schema->city_name = $request->input('city_name');
        $schema->district_name = $request->input('district_name');
        $schema->price = $request->input('price');
        $schema->location = $request->input('location');
        $schema->status ='pending'; // Set status or default to 'pending'
        $schema->save();

        return redirect()->back()->with('success', 'Form submitted successfully!');
    } catch (\Exception $e) {
        Log::error('Schema Save Error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}



    public function show($id)
    {
        $schema = Schema::findOrFail($id);
        return view('formschema.show', compact('schema'));
    }

    public function edit($id)
    {
        $schema = Schema::findOrFail($id);
        return view('formschema.edit', compact('schema'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'identity_number' => 'nullable',
            'client_birth' => 'nullable',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'schema' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|string',
            'location' => 'required|string',
            'status' => 'in:pending,approve,refused',
        ]);

        $schema = Schema::findOrFail($id);

        try {
            Log::info('Handling File Updates');

            // Update identity file if present
            if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
                $uploadedFile = $request->file('identity');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $schema->identity = 'images/schemas/' . $imageName;
            }

            // Update electronic instrument file if present
            if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
                $uploadedFile = $request->file('electronic_instrument');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $schema->electronic_instrument = 'images/schemas/' . $imageName;
            }

            // Update schema file if present
            if ($request->hasFile('schema') && $request->file('schema')->isValid()) {
                $uploadedFile = $request->file('schema');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move(public_path('images/schemas'), $imageName);
                $schema->schema = 'images/schemas/' . $imageName;
            }

            Log::info('File Updates Successful');

            // Update other fields
            $schema->identity_number = $request->input('identity_number');
            $schema->client_birth = $request->input('client_birth');
            $schema->city_name = $request->input('city_name');
            $schema->district_name = $request->input('district_name');
            $schema->price = $request->input('price');
            $schema->location = $request->input('location');
            $schema->status = $request->input('status');
            $schema->save();

            return redirect()->back()->with('success', 'Form updated successfully!');
        } catch (\Exception $e) {
            Log::error('Schema Update Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, $id) // Use the imported Request class here
    {
        $schema = Schema::findOrFail($id);
        $schema->status = $request->status;
        $schema->save();

        return redirect()->back()->with('success', 'Status updated successfully!');
    }
    public function destroy($id)
    {
        $schema = Schema::findOrFail($id);
        $schema->delete();

        return redirect()->back()->with('success', 'Schema deleted successfully!');
    }
}
