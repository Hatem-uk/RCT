<?php
namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\ServiceUser;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class ServiceUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    try {
        // Get the authenticated user
        $user = Auth::user();

        // Fetch all service records for the authenticated user
        $services = ServiceUser::where('user_id', $user->id)->get();

        // Check if there are any services for the user
        if ($services->isEmpty()) {
            return response()->json(['message' => 'لا توجد خدمات مسجلة لهذا المستخدم.'], 404);
        }

        // Append order_id to each service record and filter out those without orders
        $filteredServices = $services->map(function ($service) {
            $order = Order::where('service_user_id', $service->id)->first();

            if ($order && $order->id !== null) {
                Log::info('Service ID: ' . $service->id . ' - Found Order:', $order->toArray());
                $service->order_id = $order->id;
                return $service;
            }

            return null; // Exclude this service if no order is found
        })->filter(); // Remove null values

        // Return response
        return response()->json([
            'message' => 'تم جلب قائمة الخدمات بنجاح.',
            'data' => $filteredServices->values() // Reset array keys
        ], 200);

    } catch (\Exception $e) {
        Log::error('Error fetching services with orders: ' . $e->getMessage());
        return response()->json(['error' => 'فشل في استرجاع الخدمات.'], 500);
    }
}





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $user = Auth::user(); // Get the authenticated user

    // Validate the request data using request validation
    $validated = $request->validate([
        'service' => 'required|string|max:255',
        'space' => 'nullable|string|max:255',
        'identity' => 'nullable|string|max:255',
        'cardNumber' => 'nullable|string|max:255',
        'city' => 'required|string|max:255',
        'street' => 'nullable|string|max:255',
        'location' => 'nullable|string|max:255',
         'status' => 'nullable|string|max:255',
        'image1' => 'nullable|image|max:2048',
        'image2' => 'nullable|image|max:2048',
    ]);

    // Attach the authenticated user's ID to the validated data
     $validated['user_id'] = $user->id;

    // Handle image uploads and store the file paths
    $validated['image1'] = $this->uploadImage($request, 'image1', $validated);
    $validated['image2'] = $this->uploadImage($request, 'image2', $validated);

    // Create a new service record
    $service = ServiceUser::create($validated);

    return response()->json([
        'message' => 'Service record created successfully.',
        'data' => $service,
    ], 201);
}

/**
 * Handle image upload and return the file path.
 */
private function uploadImage(Request $request, $imageField, $validated)
{
    if ($request->hasFile($imageField) && $request->file($imageField)->isValid()) {
        $uploadedFile = $request->file($imageField);
        $fileName = time() . '_' . $imageField . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/service'), $fileName);
        return 'images/service/' . $fileName;
    }

    return $validated[$imageField] ?? null;
}

    /**
     * Display the specified resource.
     */
    public function show(ServiceUser $serviceUser)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ServiceUser $serviceUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ServiceUser $serviceUser)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ServiceUser $serviceUser)
    {
        //
    }
}
