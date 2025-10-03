<?php

namespace App\Http\Controllers;
use App\Models\GoodList;

use App\Models\OldBuilding;
use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\HouseCreatedEmail;
use App\Mail\OrderCreatedEmail;
use App\Traits\ResponseTrait;

use Illuminate\Support\Facades\Artisan;

class HouseControllerApi extends Controller
{

    use ResponseTrait;

public function index(Request $request)
{
    try {
        $locale = app()->getLocale();

        // Retrieve approved houses
        $houses = House::query()
            ->where('status', 'approved') // Only fetch approved houses
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Trigger the deletion of old terminated houses
        Artisan::call('houses:delete-old-terminated');

        // Fetch the user's GoodList for houses
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'houses')
            ->get();

        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Transform data
        $data = $houses->map(function ($house) use ($locale, $userGoodListMap) {
            return [
                'id' => $house->id,
                'description' => $house->getTranslation('description', $locale, false) ?? $house->getTranslation('description', 'en'),
                'house_type' => $house->getTranslation('house_type', $locale, false) ?? $house->getTranslation('house_type', 'en'),
                'house_name' => $house->getTranslation('house_name', $locale, false) ?? $house->getTranslation('house_name', 'en'),
                'city_name' => $house->getTranslation('city_name', $locale, false) ?? $house->getTranslation('city_name', 'en'),
                'district_name' => $house->getTranslation('district_name', $locale, false) ?? $house->getTranslation('district_name', 'en'),
                'house_space' => $house->house_space,
                'price' => $house->price,
                'status' => $house->status,
                'created_at' => $house->created_at,
                'updated_at' => $house->updated_at,

                'location' => $house->location,
                'client_phone' => $house->client_phone,
                'identity_number' => $house->identity_number,
                'identity' => $house->identity,
                'electronic_instrument' => $house->electronic_instrument,
                'image1' => $house->image1,
                'image2' => $house->image2,
                'image3' => $house->image3,
                'image4' => $house->image4,
                'is_in_goodlist' => array_key_exists($house->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$house->id] ?? null,
                'user_id' => Auth::id(),
            ];
        });

        // Return the transformed data as JSON
return response()->json(['houses' => $data], 200);
    } catch (\Exception $e) {
        // Return an error response in JSON format
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء جلب المنازل',
            'error' => $e->getMessage(),
        ], 500);
    }
}



public function show($id)
{
    $locale = app()->getLocale();

    // Find the house by ID
    $house = House::find($id);

    // Check if the house exists
    if (!$house) {
        return $this->errorResponse("House not found", 404);
    }

    // Transform the house data
    $data = [
        'id' => $house->id,
        'description' => $house->getTranslation('description', $locale, false) ?? $house->getTranslation('description', 'en'),
        'house_type' => $house->getTranslation('house_type', $locale, false) ?? $house->getTranslation('house_type', 'en'),
        'house_name' => $house->getTranslation('house_name', $locale, false) ?? $house->getTranslation('house_name', 'en'),
        'city_name' => $house->getTranslation('city_name', $locale, false) ?? $house->getTranslation('city_name', 'en'),
        'district_name' => $house->getTranslation('district_name', $locale, false) ?? $house->getTranslation('district_name', 'en'),
        'house_space' => $house->house_space,
        'location' => $house->location,
        'client_phone' => $house->client_phone,
        'identity_number' => $house->identity_number,
         'status' => $house->status,
                'created_at' => $house->created_at,
                'updated_at' => $house->updated_at,
            'identity' => $house->identity,
            'electronic_instrument' => $house->electronic_instrument,
            'image1' => $house->image1,
            'image2' => $house->image2,
            'image3' => $house->image3,
            'image4' => $house->image4,

    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the house");
}






    public function userHouses()
    {
          try {
        $locale = app()->getLocale();

        // Retrieve approved houses
        $houses = House::query()
            ->where('status', 'approved') // Only fetch approved houses
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Trigger the deletion of old terminated houses
        Artisan::call('houses:delete-old-terminated');

        // Fetch the user's GoodList for houses
        $userGoodList = GoodList::where('user_id', Auth::id())
            ->where('item_type', 'houses')
            ->get();

        // Map item IDs to their GoodList IDs for quick lookup
        $userGoodListMap = $userGoodList->pluck('id', 'item_id')->toArray();

        // Transform data
        $data = $houses->map(function ($house) use ($locale, $userGoodListMap) {
            return [
                'id' => $house->id,
                'description' => $house->getTranslation('description', $locale, false) ?? $house->getTranslation('description', 'en'),
                'house_type' => $house->getTranslation('house_type', $locale, false) ?? $house->getTranslation('house_type', 'en'),
                'house_name' => $house->getTranslation('house_name', $locale, false) ?? $house->getTranslation('house_name', 'en'),
                'city_name' => $house->getTranslation('city_name', $locale, false) ?? $house->getTranslation('city_name', 'en'),
                'district_name' => $house->getTranslation('district_name', $locale, false) ?? $house->getTranslation('district_name', 'en'),
                'house_space' => $house->house_space,
                'price' => $house->price,
                'location' => $house->location,
                'client_phone' => $house->client_phone,
                'identity_number' => $house->identity_number,
                'identity' => $house->identity,
                 'status' => $house->status,
                'created_at' => $house->created_at,
                'updated_at' => $house->updated_at,
                'electronic_instrument' => $house->electronic_instrument,
                'image1' => $house->image1,
                'image2' => $house->image2,
                'image3' => $house->image3,
                'image4' => $house->image4,
                'is_in_goodlist' => array_key_exists($house->id, $userGoodListMap),
                'goodlist_id' => $userGoodListMap[$house->id] ?? null,
                'user_id' => Auth::id(),
            ];
        });

        // Return the transformed data as JSON
return response()->json(['houses' => $data], 200);
    } catch (\Exception $e) {
        // Return an error response in JSON format
        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء جلب المنازل',
            'error' => $e->getMessage(),
        ], 500);
    }
    }








//     public function create()
//     {
//         return view('houses.create');
//     }

        public function store(Request $request)
        {


            Log::info('API Store Method Called');

            // Validate the incoming request data
            $validated = $request->validate([
                'identity' => 'nullable|max:5048',
                'electronic_instrument' => 'required|file|max:5048',
                'identity_number' => 'nullable',
                'client_birth' => 'nullable',
                'house_type' => 'required|string',
                'house_name' => 'required|string',
                'house_space' => 'required',
                'city_name' => 'required|string',
                'district_name' => 'required|string',
                'price' => 'required',
                'description' => 'required|string',
                'location' => 'string',
                'image1' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048',
                'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
                'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
                'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
            ]);

            // Handle file uploads
            $imagePaths = [];
            try {
                Log::info('Handling File Uploads');

                // Upload identity file
                if ($request->hasFile('identity') && $request->file('identity')->isValid()) {
                    $uploadedFile = $request->file('identity');
                    $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move(public_path('images'), $imageName);
                    $imagePaths['identity'] = 'images/' . $imageName;
                } else {
                    throw new \Exception('Identity file upload failed or is invalid.');
                }

                // Upload electronic instrument file
                if ($request->hasFile('electronic_instrument') && $request->file('electronic_instrument')->isValid()) {
                    $uploadedFile = $request->file('electronic_instrument');
                    $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move(public_path('images'), $imageName);
                    $imagePaths['electronic_instrument'] = 'images/' . $imageName;
                } else {
                    throw new \Exception('Electronic instrument file upload failed or is invalid.');
                }

                // Upload image1
                if ($request->hasFile('image1') && $request->file('image1')->isValid()) {
                    $uploadedFile = $request->file('image1');
                    $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                    $uploadedFile->move(public_path('images'), $imageName);
                    $imagePaths['image1'] = 'images/' . $imageName;
                } else {
                    throw new \Exception('Image 1 upload failed or is invalid.');
                }

               if ($request->hasFile('image2') && $request->file('image2')->isValid()) {
        $uploadedFile = $request->file('image2');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images'), $imageName);
        $imagePaths['image2'] = 'images/' . $imageName;
    }

    // Upload image3 (optional)
    if ($request->hasFile('image3') && $request->file('image3')->isValid()) {
        $uploadedFile = $request->file('image3');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images'), $imageName);
        $imagePaths['image3'] = 'images/' . $imageName;
    }

    // Upload image4 (optional)
    if ($request->hasFile('image4') && $request->file('image4')->isValid()) {
        $uploadedFile = $request->file('image4');
        $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images'), $imageName);
        $imagePaths['image4'] = 'images/' . $imageName;
    }

    Log::info('File Uploads Successful', $imagePaths);

} catch (\Exception $e) {
    Log::error('File Upload Error: ' . $e->getMessage());
    return response()->json(['error' => $e->getMessage()], 400);
}
            // Save house details with associated user ID
            try {
                $house = new House();
                $house->user_id = Auth::id(); // Get authenticated user ID
                $house->identity = $imagePaths['identity']?? null;
                $house->electronic_instrument = $imagePaths['electronic_instrument'];
                $house->house_type = $request->input('house_type');
                $house->house_name = $request->input('house_name');
                $house->identity_number = $validatedData['identity_number']?? null;
                $house->client_birth = $validatedData['client_birth']?? null;
                $house->house_space = $request->input('house_space');
                $house->city_name = $request->input('city_name');
                $house->district_name = $request->input('district_name');
                $house->price = $request->input('price');
                $house->description = $request->input('description');
                $house->location = $request->input('location');
                $house->image1 = $imagePaths['image1'];
                $house->image2 = $imagePaths['image2'] ?? null; // Safely access 'image2'
    $house->image3 = $imagePaths['image3'] ?? null; // Safely access 'image3'
    $house->image4 = $imagePaths['image4'] ?? null; // Safely access 'image4'
                $house->status = 'pending'; // Set initial status
                $house->save();

                $toEmail1 = "hatimrabea@gmail.com";
                $toEmail = "apprct.notification@gmail.com";

                if (Auth::check()) {
                    $user = Auth::user(); // Get the currently authenticated user
                    Mail::to($toEmail)->send(new HouseCreatedEmail(
                        "عرض عقارى جديد",
                        $user->name,
                        $user->email,
                        $house->house_type,
                        $house->house_name,
                        $house->price,
                        $house->city_name,
                        $house->description
                    ));

                } else {
                    Log::warning('Email sending failed: User not authenticated.');
                }


return response()->json(['message' => 'House created successfully', 'house' => $house], 201);
        } catch (\Exception $e) {
            Log::error('House Save Error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function edit($id)
    {
        $house = House::findOrFail($id);
        return view('houses.edit', compact('house'));
    }

    // Update method to handle updating a house
    public function update(Request $request, $id)
    {
        $house = House::findOrFail($id);
        $request->validate([
            'house_type' => 'required|string',
            'house_space' => 'required|string',
            'city_name' => 'required|string',
            'district_name' => 'required|string',
            'price' => 'required|string',
            'status' => 'required',
        ]);


        $house->update($request->all());


        if($house->user?->fcm_token){

           if ($request->status == 'approved') {
    $this->sendFcmNotification($house->user, 'تحديث جديد', 'تمت الموافقة على المنزل الخاص بك', $house, 'edit_house', true);
}

if ($request->status == 'terminate') {
    // dd($request->status);
    $this->sendFcmNotification($house->user, 'تحديث جديد', 'تم إنهاء المنزل الخاص بك', $house, 'edit_house', true);
}
}


         return response()->json([
        'success' => true,
        'message' =>  'تم تحديث المنزل بنجاح',
    ]);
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
  return response()->json([
        'success' => true,
        'message' => 'House deleted successfully'
    ]);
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

// public function index()
    // {
    //     $houses = House::where('status', 'approved')->get();
    //     Artisan::call('houses:delete-old-terminated');

    //     return response()->json([
    //         'houses' => $houses
    //     ]);
    // }
}
