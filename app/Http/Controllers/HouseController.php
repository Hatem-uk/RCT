<?php
// app/Http/Controllers/HouseController.php

namespace App\Http\Controllers;

use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File; // Import the File facade
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\HouseCreatedEmail;
use App\Traits\NewFirebaseTrait;
use App\Traits\NotifyByFirebase;
use Illuminate\Support\Facades\Artisan;
use App\Helpers\Helper;

class HouseController extends Controller
{
    use NewFirebaseTrait;

    public function index()
    {
    $houses = House::paginate(20); // This will return a paginator instance
        Artisan::call('houses:delete-old-terminated');
    return view('houses.index', compact('houses'));
    }

    public function create()
    {
        return view('houses.create');
    }

    public function store(Request $request)
    {
        try {
            $data = self::checkData($request);
            $category = House::query()->create($data);
            return to_route('houses.create')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
 public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|string',
    ]);

    $house = House::findOrFail($id);
    $house->status = $validated['status'];
    $house->save();

    return redirect()->back()->with('success', 'تم تحديث الحالة بنجاح!');
}



    private function checkData($request): array
    {
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
        $data['house_type'] = Helper::translateData($request, 'house_type_ar', 'house_type_en');
        $data['house_name'] = Helper::translateData($request, 'house_name_ar', 'house_name_en');
        $data['city_name'] = Helper::translateData($request, 'city_name_ar', 'city_name_en');
        $data['district_name'] = Helper::translateData($request, 'district_name_ar', 'district_name_en');
        $data['house_space'] = $request->input('house_space');
        $data['location'] = $request->input('location');
        $data['client_birth'] = $request->input('client_birth'); // Make sure the correct input field is used here
        $data['client_phone'] = $request->input('client_phone');
        $data['identity_number'] = $request->input('identity_number');
         $data['price'] = $request->input('price');
         $data['status'] = $request->input('status');

        if ($request->hasFile('identity')) {
            $data['identity'] = Helper::uploadFile($request->file('identity'), 'images');
        }
        if ($request->hasFile('electronic_instrument')) {
            $data['electronic_instrument'] = Helper::uploadFile($request->file('electronic_instrument'), 'images');
        }
        if ($request->hasFile('image1')) {
            $data['image1'] = Helper::uploadFile($request->file('image1'), 'images');
        }
        if ($request->hasFile('image2')) {
            $data['image2'] = Helper::uploadFile($request->file('image2'), 'images');
        }
        if ($request->hasFile('image3')) {
            $data['image3'] = Helper::uploadFile($request->file('image3'), 'images');
        }
        if ($request->hasFile('image4')) {
            $data['image4'] = Helper::uploadFile($request->file('image4'), 'images');
        }

        // Email sending logic
        $toEmail1 = "xavio1115@gmail.com";
        $toEmail = "apprct.notification@gmail.com";

        if (Auth::check()) {
            $user = Auth::user(); // Get the currently authenticated user

            // Send the email after the house has been created
            Mail::to($toEmail)->send(new HouseCreatedEmail(
                "عرض عقارى جديد",
                $user->name,
                $user->email,
                $data['house_type']['en'], // Corrected: Access the 'en' key for the house type
                $data['house_name']['en'], // Corrected: Access the 'en' key for the house name
                $data['price'],
                 $data['city_name']['en'], // Corrected: Access the 'en' key for the city name
                $data['description']['en'] // Corrected: Access the 'en' key for the description
            ));
        }

        return $data;
    }

    public function show($id)
    {
        $house = House::findOrFail($id);
        return view('houses.show', compact('house'));
    }
    public function edit($id)
    {
        $house = House::findOrFail($id);
        return view('houses.edit', compact('house'));
    }

    // Update method to handle updating a house


public function update(Request $request, $id)
{
    try {
        $house = House::findOrFail($id); // البحث عن المنزل باستخدام ID أو إرجاع خطأ إذا لم يتم العثور عليه

        // Log the incoming request data
        Log::info('Attempting to update house', ['house_id' => $id, 'request_data' => $request->all()]);

        $data = self::checkData($request); // تحقق من البيانات القادمة

        // Perform the update
        $house->update($data); // تحديث السجل المحدد

        // Log the update success
        Log::info('House updated successfully', ['house_id' => $id, 'updated_data' => $data]);

        // Check if the user has an FCM token and send notifications
        if ($house->user?->fcm_token) {
            if ($request->status == 'approved') {
                // Log notification sending for approval
                Log::info('Sending FCM notification for approval', ['house_id' => $id, 'user_id' => $house->user->id]);
                $this->sendFcmNotification($house->user, 'تحديث جديد', 'تمت الموافقة على المنزل الخاص بك', $house, 'edit_house', true);
            }

            if ($request->status == 'terminate') {
                // Log notification sending for termination
                Log::info('Sending FCM notification for termination', ['house_id' => $id, 'user_id' => $house->user->id]);
                $this->sendFcmNotification($house->user, 'تحديث جديد', 'تم إنهاء المنزل الخاص بك', $house, 'edit_house', true);
            }
        }

        // Return success response
        return redirect()->route('houses.index')
            ->with('success', 'تم تحديث المنزل بنجاح');

    } catch (\Exception $ex) {
        // Log the exception
        Log::error('Error updating house', [
            'house_id' => $id,
            'error_message' => $ex->getMessage(),
            'stack_trace' => $ex->getTraceAsString()
        ]);

        // Return the error message to the user
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}


    public function destroy($id)
    {
        // Find the house by ID
        $house = House::find($id);

        if (!$house) {
            return redirect()->back()->with('alert', ['type' => 'error', 'message' => 'House not found.']);
        }

        // Delete images from storage
        foreach (['image1', 'image2', 'image3', 'image4'] as $imageField) {
            $imagePath = $house->{$imageField};
            if (!empty($imagePath) && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }
        }

        // Delete the house from the database
        $house->delete();

        // Redirect to houses.index with a success message
        return redirect()->route('houses.index')->with('success', 'House deleted successfully');
    }
    public function pending()
    {
        $houses = House::where('status', 'pending')->get();
        return view('houses.pending', compact('houses'));
    }

    public function approved()
    {
        $houses = House::where('status', 'approved')->get();
        return view('houses.approved', compact('houses'));
    }

    public function approve(House $house)
    {
        $house->status = 'approved';
        $house->save();

        return redirect()->route('houses.pending')->with('success', 'House approved successfully!');
    }

    public function download($file, $id)
    {
        $house = House::findOrFail($id);

        // Determine the file path based on the $file parameter
        $filePath = '';
        if ($file === 'identity') {
            $filePath = $house->identity;
        } elseif ($file === 'electronic_instrument') {
            $filePath = $house->electronic_instrument;
        } else {
            abort(404); // Handle invalid file requests
        }

        // Ensure the file exists
        if (!Storage::exists($filePath)) {
            abort(404); // Handle file not found
        }

        // Download the file
        return Storage::download($filePath);
    }
}
