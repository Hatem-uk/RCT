<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\House;
use App\Models\Order;
use App\Models\RawLand;
use App\Models\Schema;
use App\Models\Preferable;
use App\Models\SketchAndDesign;

use App\Models\DesignAndSketch;
use App\Models\PartialPay;

use App\Mail\WelcomeEmail;
use App\Models\OldBuilding;
use Illuminate\Http\Request;
use App\Mail\HouseCreatedEmail;
use App\Traits\NewFirebaseTrait;
use App\Traits\NotifyByFirebase;
use App\Models\File as FileModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\CooperationCreatedEmail;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;


class RawLandController extends Controller
{
 public function deleteUserAsset(Request $request)
{
    try {
        // Log the incoming request
        Log::info('بدأت عملية حذف الأصل', ['request' => $request->all(), 'user_id' => Auth::id()]);

        // Retrieve the type and ID of the asset from the request
        $assetType = $request->input('type'); // Can be 'oldBuilding', 'rawLand', etc.
        $assetId = $request->input('id');
        Log::info('تم استلام بيانات الأصل', ['type' => $assetType, 'id' => $assetId]);

        // Determine the model based on the type
        switch ($assetType) {
            case 'old_buildings':
                $model = OldBuilding::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
                 case 'service':
                $model = Order::where('service_user_id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'raw_lands':
                $model = RawLand::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'schemas':
                $model = Schema::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'house':
                $model = House::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'order':
                $model = Order::where('id', $assetId)->where('user_id', Auth::id())->first();

                // Check if the order has any associated partial payments
                if ($model && $model->partialPays()->exists()) {
                    Log::warning('لا يمكن حذف الطلب بسبب وجود دفعات جزئية', ['order_id' => $assetId]);
                    return response()->json(['message' => 'لا يمكنك الحذف لأن هناك دفعة جزئية مرتبطة بهذا الطلب'], 400);
                }
                break;
            case 'Preferable':
                $model = Preferable::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'SketchAndDesign':
                $model = SketchAndDesign::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            case 'DesignAndSketch':
                $model = DesignAndSketch::where('id', $assetId)->where('user_id', Auth::id())->first();
                break;
            default:
                Log::error('نوع الأصل غير صالح', ['type' => $assetType]);
                return response()->json(['error' => 'نوع الأصل غير صالح'], 400);
        }

        // Check if the model exists
        if (!$model) {
            Log::warning('لم يتم العثور على الأصل', ['type' => $assetType, 'id' => $assetId]);
            return response()->json(['message' => 'لم يتم العثور على الأصل'], 404);
        }

        // Log before deleting the asset
        Log::info('يتم الآن حذف الأصل', ['type' => $assetType, 'id' => $assetId]);

        // Delete the asset
        $model->delete();

        // Log the deletion
        Log::info('تم حذف الأصل بنجاح', ['type' => $assetType, 'id' => $assetId]);

        return response()->json(['message' => ucfirst($assetType) . ' تم حذفه بنجاح']);
    } catch (\Exception $e) {
        // Log the error and return a 500 response with an error message
        Log::error('خطأ في حذف الأصل', [
            'error_message' => $e->getMessage(),
            'user_id' => Auth::id(),
            'request' => $request->all()
        ]);
        return response()->json(['error' => 'فشل في حذف الأصل'], 500);
    }
}


    public function userRawLands()
    {

        try {
            // Fetch Old Buildings and Raw Lands that belong to the currently authenticated user
            $oldBuildings = OldBuilding::where('user_id', Auth::id())->get();
            $rawLands = RawLand::where('user_id', Auth::id())->get();
            $schemas = Schema::where('user_id', Auth::id())->get();




            // Return Old Buildings and Raw Lands as JSON response
            return response()->json([
                'oldBuildings' => $oldBuildings,
                'rawLands' => $rawLands,
                'Schema' => $schemas

            ]);
        } catch (\Exception $e) {
            // Log the error and return a 500 response with an error message
            Log::error('Error fetching buildings and houses: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to retrieve buildings and houses'], 500);
        }
    }
    public function index()
    {
        $rawLands = RawLand::all();
        return response()->json($rawLands);
    }

    public function create()
    {
        return response()->json(['message' => 'Form creation endpoint']);
    }

public function store(Request $request)
{
    // Validate incoming request data
    $validatedData = $request->validate([
        'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        'city_name' => 'required|string',
        'district_name' => 'required|string',
        'price' => 'required|string',
        'identity_number' => 'nullable|string',
        'client_birth' => 'nullable|string',
        'location' => 'required|string',
        'status' => 'in:pending,approve,refused',
    ]);

    $imagePaths = [];

    // Handle identity file upload
    if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
        $uploadedFile = $request->file('identity');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/rawlands'), $imageName);
        $imagePaths['identity'] = 'images/rawlands/' . $imageName;
    }

    // Handle electronic instrument file upload
    if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
        $uploadedFile = $request->file('electronic_instrument');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/rawlands'), $imageName);
        $imagePaths['electronic_instrument'] = 'images/rawlands/' . $imageName;
    }

    try {
        // Create a new RawLand instance and set its attributes
        $rawLand = new RawLand();
        $rawLand->user_id = Auth::id(); // Get authenticated user ID
        $rawLand->identity = $imagePaths['identity'] ?? null;
        $rawLand->identity_number = $validatedData['identity_number'] ?? null; // Make sure this field is part of your validation if required
        $rawLand->client_birth = $validatedData['client_birth'] ?? null; // Same as above
        $rawLand->electronic_instrument = $imagePaths['electronic_instrument'] ?? null;
        $rawLand->city_name = $validatedData['city_name'];
        $rawLand->district_name = $validatedData['district_name'];
        $rawLand->price = $validatedData['price'];
        $rawLand->location = $validatedData['location'];
        $rawLand->status = 'pending'; // Set initial status

        $rawLand->save();

        // Log the successful creation of raw land
        Log::info('Raw land created', $rawLand->toArray());

        // Return a successful JSON response
        return response()->json([
            'message' => 'Raw land created successfully!',
            'data' => $rawLand,
        ], 201);
    } catch (\Exception $e) {
        // Log and return error response
        Log::error('Raw land Save Error: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to save raw land: ' . $e->getMessage()], 500);
    }
}

  public function update(Request $request, $id)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        'city_name' => 'required|string',
        'district_name' => 'required|string',
         'location' => 'required|string',
                     'price' => 'required',

        'status' => 'in:pending,approve,refused',
        'identity_number' => 'nullable|string',
        'client_birth' => 'nullable|date'
    ]);

    // Find the raw land by ID
    $rawLand = RawLand::findOrFail($id);

    $imagePaths = [];

    // Handle identity file update
    if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
        $uploadedFile = $request->file('identity');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/rawlands'), $imageName);
        $imagePaths['identity'] = 'images/rawlands/' . $imageName;
        $rawLand->identity = $imagePaths['identity'];
    }

    // Handle electronic instrument file update
    if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
        $uploadedFile = $request->file('electronic_instrument');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/rawlands'), $imageName);
        $imagePaths['electronic_instrument'] = 'images/rawlands/' . $imageName;
        $rawLand->electronic_instrument = $imagePaths['electronic_instrument'];
    }

    // Update other fields
    $rawLand->identity_number = $validatedData['identity_number'] ?? $rawLand->identity_number;
    $rawLand->client_birth = $validatedData['client_birth'] ?? $rawLand->client_birth;
    $rawLand->city_name = $validatedData['city_name'];
    $rawLand->district_name = $validatedData['district_name'];
     $rawLand->location = $validatedData['location'];
             $oldBuilding->price = $validatedData['price']; // Ensure this is passed correctly

    $rawLand->status = $validatedData['status'];

    // Save the updated raw land record
    $rawLand->save();

    // Send email notification
    $toEmail = "apprct.notification@gmail.com";
    $user = Auth::user(); // Get the currently authenticated user
    Mail::to($toEmail)->send(new CooperationCreatedEmail(
        "تم تحديث ارض خام",
        $user->name,
        $user->email
    ));

    // Log the update action
    Log::info('Raw land updated', $rawLand->toArray());

    // Return a JSON response with a success message and the updated data
    return response()->json([
        'message' => 'Raw land updated successfully!',
        'data' => $rawLand
    ], 200);
}



    public function updateStatus(Request $request, $id)
    {
        $rawLand = RawLand::findOrFail($id);
        $rawLand->status = $request->status;
        $rawLand->save();

        return response()->json([
            'message' => 'Status updated successfully!',
            'data' => $rawLand
        ]);
    }

    public function show($id)
    {
        $rawLand = RawLand::findOrFail($id);
        return response()->json($rawLand);
    }

    public function destroy($id)
    {
        $rawLand = RawLand::findOrFail($id);
        $rawLand->delete();

        return response()->json(['message' => 'Raw land deleted successfully!']);
    }


public function accept(Request $request)
{
    $acceptMessage = 'You have successfully approved this request';

    try {
        // Log the incoming request data
        Log::info('Starting request approval', [
            'type' => $request->type,
            'data_id' => $request->data_id,
            'agreed_terms' => $request->agreed_terms,
            'file_present' => $request->hasFile('file'),
            'user_id' => auth()->user()->id,
        ]);

        // Validate the request
        $request->validate([
            'type' => 'required',
            'data_id' => 'required',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ]);

        // Retrieve the model based on type and data_id
        // $model = $this->getModel($request->type, $request->data_id);
        // if (!$model) {
        //     Log::error('Invalid type in request', ['type' => $request->type, 'data_id' => $request->data_id]);
        //     return response()->json(['error' => 'Invalid type'], 400);
        // }
$model = $this->getModel($request->type, $request->data_id);
if (!$model) {
    Log::error('Invalid type in request', ['type' => $request->type, 'data_id' => $request->data_id]);
    return response()->json(['error' => 'Invalid type'], 400);
}

        DB::beginTransaction(); // Begin transaction for safety

        // Update the model's status
        Log::info('Updating user status to approved', ['model_id' => $model->id]);

        $model->user_status = 'approved';
        $model->agreed_terms = $request->agreed_terms;
        $model->save();

        // Handle file upload if present
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $fileRecord = $this->uploadFile($request->file('file'), 'user');
            $model->files()->save($fileRecord);

            // Log the file upload information
            Log::info('File uploaded successfully', [
                'file_name' => $fileRecord->file_name,
                'file_path' => $fileRecord->path,
            ]);
        }

        DB::commit(); // Commit the transaction

        // Log success
        Log::info('Request approved successfully', [
            'model_id' => $model->id,
            'user_status' => $model->user_status,
        ]);

        // Return success response
        return response()->json([
            'message' => $acceptMessage,
            'data' => $model,
        ]);

    } catch (Exception $e) {
        DB::rollBack(); // Rollback the transaction on error

        // Log the exception and any relevant data
        Log::error('Error processing request approval', [
            'error_message' => $e->getMessage(),
            'type' => $request->type,
            'data_id' => $request->data_id,
            'user_id' => auth()->user()->id,
            'trace' => $e->getTraceAsString(),
        ]);

        // Return error response
        return response()->json(['error' => 'An error occurred while processing the request'], 500);
    }
}

public function clearNotificationCount(Request $request)
{
       $user = Auth::user();

    if (!$user) {
        return response()->json(['error' => 'User not found.'], 404);
    }

    // Get the current notification count before clearing
    $count = $user->notification_count;

    // Reset the notification count to 0
    $user->notification_count = 0;
    $user->save();

    // Log the clearing
    Log::info('Notification count cleared', ['user_id' => $user->id, 'cleared_count' => $count]);

    // Return the count before clearing
    return response()->json([
        'user_id' => $user->id,
        'cleared_count' => $count,
    ], 200);
}

// public function accept(Request $request)
// {
//     $acceptMessage = 'You have successfully approved this request';

//     try {
//         // Log initial request details
//         Log::info('Starting request approval', [
//             'type' => $request->type,
//             'data_id' => $request->data_id,
//             'agreed_terms' => $request->agreed_terms,
//             'file_present' => $request->hasFile('file'),
//             'user_id' => auth()->user()->id,
//         ]);

//         // Validate the request
//         $request->validate([
//             'type' => 'required|string',
//             'data_id' => 'required|integer',
//             'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
//         ]);

//         // Log before fetching the model
//         Log::info('Attempting to fetch model', ['type' => $request->type, 'data_id' => $request->data_id]);

//         // Fetch the model or return a 404 if not found
//         $model = $this->getModel($request->type, $request->data_id);
//         if (!$model) {
//             Log::error('Model not found', ['type' => $request->type, 'data_id' => $request->data_id]);
//             return response()->json(['error' => 'Model not found'], 404);
//         }

//         DB::beginTransaction(); // Start transaction

//         Log::info('Updating model status to approved', ['model_id' => $model->id]);

//         // Update model's user status and agreed terms
//         $model->user_status = 'approved';
//         $model->agreed_terms = $request->agreed_terms;
//         $model->save();

//         // Handle file upload if present
//         if ($request->hasFile('file') && $request->file('file')->isValid()) {
//             $fileRecord = $this->uploadFile($request->file('file'), 'user');
//             $model->files()->save($fileRecord);

//             Log::info('File uploaded successfully', [
//                 'file_name' => $fileRecord->file_name,
//                 'file_path' => $fileRecord->path,
//             ]);
//         }

//         DB::commit(); // Commit the transaction

//         Log::info('Request approved successfully', [
//             'model_id' => $model->id,
//             'user_status' => $model->user_status,
//         ]);

//         // Return success response
//         return response()->json([
//             'message' => $acceptMessage,
//             'data' => $model,
//         ]);

//     } catch (ModelNotFoundException $e) {
//         // Handle case where the model was not found
//         DB::rollBack(); // Rollback on failure
//         Log::error('Model not found in database', [
//             'type' => $request->type,
//             'data_id' => $request->data_id,
//             'user_id' => auth()->user()->id,
//             'error_message' => $e->getMessage(),
//         ]);
//         return response()->json(['error' => 'Requested data not found'], 404);

//     } catch (Exception $e) {
//         DB::rollBack(); // Rollback on failure
//         Log::error('Error processing request approval', [
//             'error_message' => $e->getMessage(),
//             'type' => $request->type,
//             'data_id' => $request->data_id,
//             'user_id' => auth()->user()->id,
//             'trace' => $e->getTraceAsString(),
//         ]);

//         return response()->json(['error' => 'An error occurred while processing the request'.$e->getMessage()], 500);
//     }
//}


    public function decline(Request $request)
    {
        $declineMessage = 'You have successfully declined this request';

        $request->validate([
            'type' => 'required',
            'data_id' => 'required',
            'agreed_terms' => 'required',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
        ]);

        $model = $this->getModel($request->type, $request->data_id);
        if (!$model) {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        $model->user_status = 'declined';
        $model->agreed_terms = $request->agreed_terms;
        $model->save();

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $fileRecord = $this->uploadFile($request->file('file'), 'admin');
            $model->files()->save($fileRecord);
        }

        return response()->json([
            'message' => $declineMessage,
            'data' => $model,
        ]);
    }


    private function getModel($type, $dataId)
    {
        switch ($type) {
            case 'rawland':
                return RawLand::findOrFail($dataId);
            case 'formschema':
                return Schema::findOrFail($dataId);
            case 'oldbuilding':
                return OldBuilding::findOrFail($dataId);
                case 'orders':
                    return Order::findOrFail($dataId);
                    case 'houses':
                    return House::findOrFail($dataId);
            default:
                return null;
        }
    }

    private function uploadFile($file, $fileType)
    {



        $imageName = time() . '_' . $file->getClientOriginalName();
        $path =    $file->move(public_path('files'), $imageName);

        $fileRecord = new FileModel();
        $fileRecord->file_path = 'files/' . $imageName;;
        $fileRecord->file_type = $fileType;

        return $fileRecord;
    }
}
