<?php
namespace App\Http\Controllers\Api;
use App\Mail\WelcomeEmail;

use App\Models\OldBuilding;
use Illuminate\Http\Request;
use App\Mail\HouseCreatedEmail;
use App\Traits\NewFirebaseTrait;
use App\Traits\NotifyByFirebase;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\CooperationCreatedEmail;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Import Log facade for logging

class OldBuildingController extends Controller
{

     public function useroldBuildings()
    {
        // Fetch only the houses that belong to the currently authenticated user
        $oldBuildings = OldBuilding::where('user_id', Auth::id())->get();

        // Return the view with the houses
    return response()->json($oldBuildings); // Return houses as JSON response
    }

    public function index()
    {
        $oldBuildings = OldBuilding::all();
        return response()->json($oldBuildings);
        }

    public function create()
    {
        return response()->json(['message' => 'تم إنشاء البناء القديم بنجاح']);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'identity_number' => 'nullable',
            'client_birth' => 'nullable',

            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required',
            'location' => 'string',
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
$toEmail = "apprct.notification@gmail.com";

    $user = Auth::user(); // Get the currently authenticated user
    Mail::to($toEmail)->send(new CooperationCreatedEmail(
        "تم اضافه بناء قديم جديد",
        $user->name,
        $user->email
    ));
        return response()->json([
            'message' => 'oldBuilding created successfully!',
            'data' => $oldBuilding
        ], 201);
    } catch (\Exception $e) {
        Log::error('oldBuilding Save Error: ' . $e->getMessage());
        return response()->json(['error' => 'فشل في حفظ البناء القديم ' . $e->getMessage()], 500);
    }

    }

    public function updateStatus(Request $request, $id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        $oldBuilding->status = $request->status;
        $oldBuilding->save();

        return response()->json([
            'message' => 'تم تحديث الحالة بنجاح!',
            'data' => $oldBuilding
        ]);

    }

    public function destroy($id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        $oldBuilding->delete();

        return response()->json(['message' => 'تم حذف البناء القديم بنجاح.']);
    }

    public function show($id)
    {
        $oldBuilding = OldBuilding::findOrFail($id);
        return response()->json($oldBuilding);
    }
}
