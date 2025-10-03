<?php

namespace App\Http\Controllers\Api;

use App\Mail\WelcomeEmail;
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
use App\Models\Schema; // Import the Schema model
use Illuminate\Http\Request; // Import the Request class
use Illuminate\Support\Facades\Log; // Import Log facade for logging

class FormSchemaController extends Controller
{
     public function userFormschemas()
    {
        $schemas = Schema::where('user_id', Auth::id())->get();

    return response()->json($schemas);
    }
    public function index()
    {
        $schemas = Schema::all();
        return view('formschema.index', compact('schemas'));
    }

    public function create()
       {
        return response()->json(['message' => 'تم إنشاء بنجاح']);
    }


//     public function store(Request $request) // Use the imported Request class here
//     {
//         $validatedData = $request->validate([
//             'identity' => 'required|file|mimes:jpg,jpeg,png,pdf',
//             'electronic_instrument' => 'required|file|mimes:jpg,jpeg,png,pdf',
//             'schema' => '=file|mimes:jpg,jpeg,png,pdf',
//             'city_name' => 'required|string',
//             'district_name' => 'required|string',
//                 'price' => 'required',
//             'location' => 'required|string',
//         ]);

//         $imagePaths = [];
//         try {
//             Log::info('Handling File Uploads');

//             // Upload identity file
//             if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
//                 $uploadedFile = $request->file('identity');
//                 $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
//                 $uploadedFile->move(public_path('images/schemas'), $imageName);
//                 $imagePaths['identity'] = 'images/schemas/' . $imageName;
//             } else {
//                 throw new \Exception('Identity file upload failed or is invalid.');
//             }

//             // Upload electronic instrument file
//             if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
//                 $uploadedFile = $request->file('electronic_instrument');
//                 $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
//                 $uploadedFile->move(public_path('images/schemas'), $imageName);
//                 $imagePaths['electronic_instrument'] = 'images/schemas/' . $imageName;
//             } else {
//                 throw new \Exception('Electronic instrument file upload failed or is invalid.');
//             }

//             // Upload schema file
//             if ($request->hasFile('schema') && $request->file('schema')->isValid()) {
//                 $uploadedFile = $request->file('schema');
//                 $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
//                 $uploadedFile->move(public_path('images/schemas'), $imageName);
//                 $imagePaths['schema'] = 'images/schemas/' . $imageName;
//             } else {
//                 throw new \Exception('Schema file upload failed or is invalid.');
//             }

//             Log::info('File Uploads Successful', $imagePaths);
//         } catch (\Exception $e) {
//             Log::error('File Upload Error: ' . $e->getMessage());
//             return response()->json(['error' => $e->getMessage()], 400);
//         }

//         $validatedData = array_merge($validatedData, $imagePaths);
//       $schema =Schema::create($validatedData);
//   Log::info('Saved Data:', $validatedData);

//         return response()->json(['message' => 'Form submitted successfully!', 'data' => $schema], 201);

//     }

public function store(Request $request)
{
    // Validate the incoming request data
    $validated = $request->validate([
        'identity' => 'nullable|mimes:jpg,jpeg,png,pdf',
        'identity_number' => 'nullable',
        'client_birth' => 'nullable',
    'electronic_instrument' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5048',
        'schema' => 'required|mimes:jpg,jpeg,png,pdf|max:5048',
        'city_name' => 'required|string',
        'district_name' => 'required|string',
        'price' => 'required',
            'location' => 'string',
    ]);

    // Handle file uploads
    try {
        $imagePaths = $this->handleFileUploads($request);
        Log::info('File Uploads Successful', $imagePaths);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 400);
    }

    // Save schema details with associated user ID
    try {
        $schema = new Schema();
        $schema->user_id = Auth::id(); // Get authenticated user ID
        $schema->fill([
            'identity' => $imagePaths['identity'],
            'electronic_instrument' => $imagePaths['electronic_instrument'],
            'identity_number' => $request->input('identity_number'),
            'client_birth' => $request->input('client_birth'),
            'schema' => $imagePaths['schema'],
            'city_name' => $request->input('city_name'),
            'district_name' => $request->input('district_name'),
            'price' => $request->input('price'),
            'location' => $request->input('location'),
            'status' => 'pending', // Set status to 'pending'
        ]);
        $schema->save();

        // Send notification email
        $this->sendEmailNotification($schema);

            return response()->json(['message' => 'تم إنشاء المخطط بنجاح', 'schema' => $schema], 201);
    } catch (\Exception $e) {
        Log::error('Schema Save Error: ' . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

// Method to handle file uploads
private function handleFileUploads(Request $request)
{
    $imagePaths = [];
    $files = ['identity', 'electronic_instrument', 'schema'];

    foreach ($files as $file) {
        if ($request->hasFile($file) && $request->file($file)->isValid()) {
            $uploadedFile = $request->file($file);
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/schemas'), $imageName);
            $imagePaths[$file] = 'images/schemas/' . $imageName;
        } else {
                throw new \Exception(ucfirst($file) . ' فشل تحميل الملف أو الملف غير صالح.');
        }
    }

    return $imagePaths;
}

// Method to send email notification
private function sendEmailNotification($schema)
{
    $toEmail = "apprct.notification@gmail.com";
    $user = Auth::user(); // Get the currently authenticated user

    Mail::to($toEmail)->send(new CooperationCreatedEmail(
        "تم اضافه مخطط جديد",
        $user->name,
        $user->email
    ));
}


    public function show($id)
    {
        $schema = Schema::findOrFail($id);
        return response()->json($schema);
    }



    public function updateStatus(Request $request, $id) // Use the imported Request class here
    {
        $schema = Schema::findOrFail($id);
        $schema->status = $request->status;
        $schema->save();

        // تحديث الحالة بنجاح
        return response()->json(['message' => 'تم تحديث الحالة بنجاح!', 'data' => $schema]);
    }
    public function destroy($id)
    {
        $schema = Schema::findOrFail($id);
        $schema->delete();

        return response()->json(['message' => 'تم حذف المخطط بنجاح!']);
    }
}
