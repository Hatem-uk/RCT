<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\House;
use App\Models\User;

use App\Models\Order;
use App\Models\Schema;
use App\Models\RawLand;
use App\Models\OldBuilding;
use Illuminate\Http\Request;
use App\Traits\NewFirebaseTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Import Log facade for logging

class RawLandController extends Controller
{

    use NewFirebaseTrait;
    public function index()
    {
        // Paginate the raw lands with 10 items per page
        $rawLands = RawLand::paginate(25); // Adjust the number (10) as per your requirement

        return view('rawland.index', compact('rawLands'));
    }


    public function create()
    {
        return view('rawland.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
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
            $uploadedFile->move(public_path('images/rawlands'), $imageName);
            $imagePaths['identity'] = 'images/rawlands/' . $imageName;
        }

        if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
            $uploadedFile = $request->file('electronic_instrument');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move(public_path('images/rawlands'), $imageName);
            $imagePaths['electronic_instrument'] = 'images/rawlands/' . $imageName;
        }

        try {
            $rawLand = new RawLand();
            $rawLand->user_id = Auth::id(); // Get authenticated user ID

    $rawLand->identity = $imagePaths['identity'] ?? null;
            $rawLand->identity_number = $validatedData['identity_number']?? null;
            $rawLand->client_birth = $validatedData['client_birth']?? null;            $rawLand->electronic_instrument = $imagePaths['electronic_instrument'] ?? null;
            $rawLand->city_name = $validatedData['city_name'];
            $rawLand->district_name = $validatedData['district_name'];
            $rawLand->price = $validatedData['price']; // Ensure this is passed correctly
            $rawLand->location = $validatedData['location'];
            $rawLand->status = 'pending'; // Set initial status

            $rawLand->save();

                        Log::info('Raw land created', $rawLand->toArray());

            return redirect()->route('rawland.index')->with('success', 'Raw land created successfully!');
        } catch (\Exception $e) {
            Log::error('Raw land Save Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save raw land: ' . $e->getMessage()], 500);
        }
    }
    public function updateStatus(Request $request, $id)
    {
        $rawLand = RawLand::findOrFail($id);
        $rawLand->status = $request->status;
        $rawLand->save();

        return redirect()->route('rawland.index')->with('success', 'Status updated successfully!');
    }

    public function show($id)
    {
        $rawLand = RawLand::findOrFail($id);
        return view('rawland.show', compact('rawLand'));
    }
    public function edit($id)
    {
        $rawLand = RawLand::findOrFail($id);
        return view('rawland.edit', compact('rawLand'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'identity' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'electronic_instrument' => 'nullable|file|mimes:jpg,jpeg,png,pdf',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|string',
            'location' => 'required|string',
            'status' => 'in:pending,approve,refused',
        ]);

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

        $rawLand->identity_number = $validatedData['identity_number'] ?? $rawLand->identity_number;
        $rawLand->client_birth = $validatedData['client_birth'] ?? $rawLand->client_birth;
        $rawLand->city_name = $validatedData['city_name'];
        $rawLand->district_name = $validatedData['district_name'];
        $rawLand->price = $validatedData['price'];
        $rawLand->location = $validatedData['location'];
        $rawLand->status = $validatedData['status'];

        $rawLand->save();

                        Log::info('Raw land created', $rawLand->toArray());
        return redirect()->route('rawland.index')->with('success', 'Raw land updated successfully!');
    }
    public function destroy($id)
    {
        $rawLand = RawLand::findOrFail($id);
        $rawLand->delete();

        return redirect()->route('rawland.index')->with('success', 'Raw land deleted successfully!');
    }


    public function sendNotifications($id, $type = null)
    {
        $file = true;

        return view('app.notifications.create-with-file', compact('id', 'file', 'type'));
    }
  public function sendNotificationsALL()
    {
               return view('app.notifications.create-with-fileALL');

    }


public function sendNotificationToAllUsers(Request $request)
{
    // Log the start of the function execution
    Log::info('sendNotificationToAllUsers called', ['request' => $request->all()]);

    try {
        // Validate the input
        $validatedData = $request->validate([
            'title' => 'required|string',
            'text' => 'required|string',
            'file' => 'nullable|file', // Accepts any type of file
        ]);
        Log::info('Validation passed', ['validatedData' => $validatedData]);

        $fileRecord = null;
        $fileUrl = null;

        // Handle the uploaded file, if any
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            if ($file->isValid()) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = 'files/' . $fileName;
                $file->move(public_path('files'), $fileName);

                // Optionally, you can upload the file to cloud storage (like Firebase Storage, AWS S3, etc.)
                // Here, we'll just use the public path for simplicity.
                $fileUrl = asset($filePath);  // Get the URL of the file for FCM

                // Create a file record in your database, if needed
                $fileRecord = new File();
                $fileRecord->file_path = $filePath;
                $fileRecord->file_type = 'admin';
                Log::info('File uploaded and file record created', ['fileUrl' => $fileUrl]);
            } else {
                Log::warning('File upload failed due to invalid file', ['file' => $file]);
            }
        }

        // Send notification to all users
        $users = User::all();
        $sentCount = 0;

        foreach ($users as $user) {
            // Assuming sendFcmNotification is a method that sends the notification
            // Pass the file URL as part of the notification payload
            $sent = $this->sendFcmNotification($user, $request->title, $request->text, "$fileUrl", "no type", true);

            if ($sent) {
                $sentCount++;

                // Increment the notification count for the user
                $user->notification_count += 1;
                $user->save();

                Log::info('Notification sent successfully', ['userId' => $user->id, 'title' => $request->title, 'fileUrl' => $fileUrl]);
            } else {
                Log::warning('Failed to send notification', ['userId' => $user->id, 'title' => $request->title]);
            }
        }

        if ($sentCount > 0) {
            return redirect()->back()->with('message', "$sentCount notifications sent successfully.");
        } else {
            return redirect()->back()->with('message', 'Failed to send any notifications.');
        }

    } catch (\Exception $e) {
        // Log any unexpected errors
        Log::error('An error occurred in sendNotificationToAllUsers', ['exception' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);
        return redirect()->back()->with('message', 'An error occurred. Please try again.');
    }
}
public function storeNotifications(Request $request)
{
    // Log the start of the function execution
    Log::info('storeNotifications called', ['request' => $request->all()]);

    try {
        // Validate the input
        $validatedData = $request->validate([
            'title' => 'required|string',
            'text' => 'required|string',
            'file' => 'nullable|file', // Accepts any type of file
            'id' => 'required|integer',
            'type' => 'required|string',
        ]);
        Log::info('Validation passed', ['validatedData' => $validatedData]);

        $fileRecord = null;
        $filePath = null;

        // Handle the uploaded file, if any
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            if ($file->isValid()) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = 'files/' . $fileName;
                $file->move(public_path('files'), $fileName);

                // Create a file record
                $fileRecord = new File();
                $fileRecord->file_path = $filePath;
                $fileRecord->file_type = 'admin';
                Log::info('File uploaded and file record created', ['filePath' => $filePath]);
            } else {
                Log::warning('File upload failed due to invalid file', ['file' => $file]);
            }
        }

        // Fetch the appropriate record based on the type
        $record = match ($request->type) {
            'rawland' => RawLand::find($request->id),
            'oldbuilding' => OldBuilding::find($request->id),
            'formschema' => Schema::find($request->id),
            'houses' => House::find($request->id),
            'orders' => Order::find($request->id),
            default => null,
        };

        if (!$record) {
            Log::error('Record not found', ['type' => $request->type, 'id' => $request->id]);
            return redirect()->back()->with('message', 'Record not found.');
        }

        // Save the file record to the associated model, if applicable
        if ($fileRecord) {
            $record->files()->save($fileRecord);
            $record['file'] = $filePath;
            Log::info('File record saved to model', ['recordId' => $record->id, 'filePath' => $filePath]);
        }

        // Send the notification if the record has an associated user
        if ($record->user) {
            $sent = $this->sendFcmNotification($record->user, $request->title, $request->text, $record, $request->type, true);

            if ($sent) {
                // Increment the notification count for the user
                $record->user->notification_count += 1;
                $record->user->save();

                Log::info('Notification sent successfully', ['userId' => $record->user->id, 'title' => $request->title]);
                return redirect()->back()->with('message', 'Notification sent successfully.');
            } else {
                Log::warning('Failed to send notification', ['userId' => $record->user->id, 'title' => $request->title]);
                return redirect()->back()->with('message', 'Failed to send notification.');
            }
        }

        Log::warning('Record has no associated user', ['recordId' => $record->id]);
        return redirect()->back()->with('message', 'Record has no associated user.');
    } catch (\Exception $e) {
        // Log any unexpected errors
        Log::error('An error occurred in storeNotifications', ['exception' => $e->getMessage(), 'stack' => $e->getTraceAsString()]);
        return redirect()->back()->with('message', 'An error occurred. Please try again.');
    }
}



    // public function storeNotifications(Request $request)
    // {

    //     // dd($request->all());
    //     $validatedData = $request->validate([
    //         'title' => 'required|string',
    //         'text' => 'required|string',
    //         'file' => 'nullable|mimes:jpg,jpeg,png,pdf',
    //     ]);
    //     $file = $request->file('file');
    //     if ($request->hasFile('file') && $file->isValid()) {
    //         $imageName = time() . '_' . $file->getClientOriginalName();
    //         $path =    $file->move(public_path('files'), $imageName);
    //         $imagePaths = 'files/' . $imageName;
    //         $fileRecord = new File();
    //         $fileRecord->file_path = $imagePaths;
    //         $fileRecord->file_type = 'admin';
    //     }



    //     if ($request->type == 'rawland') {
    //         $record = RawLand::find($request->id);
    //     } elseif ($request->type == 'oldbuilding') {

    //         $record = OldBuilding::find($request->id);
    //     } elseif ($request->type == 'formschema') {
    //         $record = Schema::find($request->id);
    //     } elseif ($request->type == 'houses') {
    //         $record = House::find($request->id);
    //     } elseif ($request->type == 'orders') {
    //         $record =  Order::find($request->id);
    //     }

    //     if ($file) {
    //         $record->files()->save($fileRecord);
    //         $record['file'] = $imagePaths;
    //     }


    //     // return $record;
    //     if($record->user){
    //         // return $record;
    //         $sent =   $this->sendFcmNotification($record->user, $request->title, $request->text, $record, $request->type, true);
    //         return redirect()->back()->with('message', 'sent  successfully.');


    //     }


    //     return redirect()->back()->with('message', 'failed to send.');
    // }


}
