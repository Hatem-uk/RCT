<?php

namespace App\Http\Controllers\Api;

use App\Models\Coupon;
use App\Models\Order;
use App\Mail\OrderCreatedEmail;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\HouseCreatedEmail;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\File; // Import the File facade
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request): OrderCollection
{
    try {
        // Get the search query if available
        $search = $request->get('search', '');

        // Retrieve only the orders for the currently authenticated user
        $orders = Order::where('user_id', Auth::id())
            ->search($search)
            ->latest()
            ->paginate();


        // Return the orders as a collection
        return new OrderCollection($orders);
    } catch (\Exception $e) {

        // Handle exception and return an error response
        return response()->json(['error' => 'فشل في استرجاع الطلبات'], 500);
    }
}


  public function userOrders()
    {
        try {
            $orders = Order::where('user_id', Auth::id())->get();
             return response()->json(['orders' => $orders]);
        } catch (\Exception $e) {
        return response()->json(['error' => 'فشل في استرجاع الطلبات'], 500);
        }
    }

  public function store(Request $request)
  {
 DB::beginTransaction();
      try {
          // Authorize the action
    //$this->authorize('create', Order::class);

    // Validate request data with custom rules, making all fields optional
    $validated = $request->validate([
        'area' => 'nullable|numeric',
        'cost' => 'nullable',
        'lat' => 'nullable',
        'long' => 'nullable',
        'main_type' => 'nullable',
        'location' => 'nullable|string',
        'status' => 'nullable|string|in:pending,canceled,accepted',
        'agreement' => 'nullable|string|in:no,yes,pending',
        'landcheckimage' => 'nullable|file',
        'electronicimage' => 'nullable|file',
        'nationalidimage' => 'nullable|file',
        'identity_number' => 'nullable',
        'client_birth' => 'nullable',
        'number' => 'nullable|string',
        'user_id' => 'nullable',
        'areaspace_id' => 'nullable',
        'build_id' => 'nullable',
        'buildtype_id' => 'nullable',
//       'coupon_id' => 'nullable',
         'service_user_id' => 'nullable',
        'opportunity_id' => 'nullable',
        'quantity' => 'nullable',
        'design_id' => 'nullable',
        'sketch_id' => 'nullable',
        'preferable_id' => 'nullable',
        'receipt_id' => 'nullable',
        'has_pool' => 'nullable|boolean',
    ]);

    // Handle file uploads
    $imagePaths = [];
    try {

        $imageDirectory = public_path('images/orders');

        // Ensure the directory exists
        if (!File::exists($imageDirectory)) {
            File::makeDirectory($imageDirectory, 0755, true);
        }

        // Handle landcheckimage file
        if ($request->hasFile('landcheckimage') && $request->file('landcheckimage')->isValid()) {
            $uploadedFile = $request->file('landcheckimage');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move($imageDirectory, $imageName);
            $imagePaths['landcheckimage'] = 'images/orders/' . $imageName;
        }

        // Handle electronicimage file
        if ($request->hasFile('electronicimage') && $request->file('electronicimage')->isValid()) {
            $uploadedFile = $request->file('electronicimage');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move($imageDirectory, $imageName);
            $imagePaths['electronicimage'] = 'images/orders/' . $imageName;
        }

        // Handle nationalidimage file (optional)
        if ($request->hasFile('nationalidimage') && $request->file('nationalidimage')->isValid()) {
            $uploadedFile = $request->file('nationalidimage');
            $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
            $uploadedFile->move($imageDirectory, $imageName);
            $imagePaths['nationalidimage'] = 'images/orders/' . $imageName;
        }

        // Merge file paths into validated data
        $validated = array_merge($validated, array_filter($imagePaths));
    } catch (\Exception $e) {
        // Handle file upload error
        return redirect()
            ->back()
            ->withErrors(['error' => 'فشل في تحميل الملفات: ' . $e->getMessage()])
            ->withInput();
    }

//    if (!is_null($request->product_id)) {
//        $product = Product::query()->findOrFail($request->product_id);
//        $validated['cost'] = $validated['cost'] - $product->discount;
//
//        if (!is_null($request->coupon)) {
//            $coupon = Coupon::query()->where('code', $request->coupon)->first();
//            if (!is_null($coupon)) {
//                $validated['coupon_id'] = $coupon->id;
//                if ($coupon->start_date <= now() && $coupon->end_date >= now()) {
//                    $validated['cost'] = $validated['cost'] - $coupon->discount;
//                } else {
//                    return \response()->json(['data' => null, 500, 'message' => 'this is coupon not valid'], 500);
//                }
//
//                $orderCouponUser = Order::query()->where('coupon_id', $coupon->id)->where('user_id', Auth::id())->first();
//
//                if ($orderCouponUser) {
//                    return \response()->json(['data' => null, 'status' => 500, "message" => 'invalid coupon']);
//                }
//            }
//        }
//    }
    // Create a new Order instance and assign attributes
    $order = new Order();
    $order->area = $validated['area'] ?? null;
    $order->cost = $validated['cost'] ?? null;
    $order->lat = $validated['lat'] ?? null;
    $order->long = $validated['long'] ?? null;
    $order->main_type = $validated['main_type'] ?? null;

    $order->location = $validated['location'] ?? null;
    $order->status = $validated['status'] ?? null;
    $order->agreement = $validated['agreement'] ?? null;
    $order->landcheckimage = $validated['landcheckimage'] ?? null;
    $order->electronicimage = $validated['electronicimage'] ?? null;
    $order->nationalidimage = $validated['nationalidimage'] ?? null;
    $order->identity_number = $validated['identity_number'] ?? null;
    $order->client_birth = $validated['client_birth'] ?? null;

    $order->number = $validated['number'] ?? null;
                $order->user_id = Auth::id(); // Get authenticated user ID
    $order->areaspace_id = $validated['areaspace_id'] ?? null;
    $order->build_id = $validated['build_id'] ?? null;
    $order->buildtype_id = $validated['buildtype_id'] ?? null;
    $order->design_id = $validated['design_id'] ?? null;
    $order->sketch_id = $validated['sketch_id'] ?? null;
    $order->preferable_id = $validated['preferable_id'] ?? null;
    $order->receipt_id = $validated['receipt_id'] ?? null;
    $order->has_pool = $validated['has_pool'] ?? null;
//    $order->product_id = $validated['product_id'] ?? null;
    $order->service_user_id = $validated['service_user_id'] ?? null;
//    $order->seller_id = $validated['product_id'] ? Product::query()->findOrfail($validated['product_id'])->seller_id : null;
    $order->opportunity_id = $validated['opportunity_id'] ?? null;
    $order->quantity = $validated['quantity'] ?? null;
//    $order->coupon_id = $validated['coupon_id'] ?? null;

    // Save the order
    $order->save();

    Log::info('Order Method Called: ' . $order->toJson());

    $toEmail = "apprct.notification@gmail.com";
    $user = Auth::user(); // Get the currently authenticated user

    if (is_null($order->service_user_id) && is_null($order->opportunity_id)) {
        Mail::to($toEmail)->send(new OrderCreatedEmail(
                "اوردر جديد",
                $user->name,
                $user->email
            ));
        }
        DB::commit();
    return new OrderResource($order);
      } catch (\Exception $e) {
          DB::rollBack();
          return response()->json(['error' => $e->getMessage()], 500);
      }

}



    public function show(Request $request, Order $order): OrderResource
    {
        return new OrderResource($order);
    }

    public function update(OrderUpdateRequest $request, Order $order): RedirectResponse
    {

        //$this->authorize('update', $order);

        $validated = $request->validated();
        $imagePaths = [];

        try {
            $imageDirectory = public_path('images/orders');

            // Ensure the directory exists
            if (!File::exists($imageDirectory)) {
                File::makeDirectory($imageDirectory, 0755, true);
            }

            // Handle landcheckimage file
            if ($request->hasFile('landcheckimage') && $request->file('landcheckimage')->isValid()) {
                // Delete the old file if it exists
                if ($order->landcheckimage && File::exists(public_path($order->landcheckimage))) {
                    File::delete(public_path($order->landcheckimage));
                }
                // Save the new file
                $uploadedFile = $request->file('landcheckimage');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move($imageDirectory, $imageName);
                $imagePaths['landcheckimage'] = 'images/orders/' . $imageName;
            }

            // Handle electronicimage file
            if ($request->hasFile('electronicimage') && $request->file('electronicimage')->isValid()) {
                // Delete the old file if it exists
                if ($order->electronicimage && File::exists(public_path($order->electronicimage))) {
                    File::delete(public_path($order->electronicimage));
                }
                // Save the new file
                $uploadedFile = $request->file('electronicimage');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move($imageDirectory, $imageName);
                $imagePaths['electronicimage'] = 'images/orders/' . $imageName;
            }

            // Handle nationalidimage file
            if ($request->hasFile('nationalidimage') && $request->file('nationalidimage')->isValid()) {
                // Delete the old file if it exists
                if ($order->nationalidimage && File::exists(public_path($order->nationalidimage))) {
                    File::delete(public_path($order->nationalidimage));
                }
                // Save the new file
                $uploadedFile = $request->file('nationalidimage');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move($imageDirectory, $imageName);
                $imagePaths['nationalidimage'] = 'images/orders/' . $imageName;
            }

            // Merge the image paths into validated data
            $validated = array_merge($validated, $imagePaths);

            // Update the order
            $order->update($validated);
        } catch (\Exception $e) {
            // Log the error for debugging purposes
            \Log::error('File update error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withErrors(['error' => 'File update failed: ' . $e->getMessage()])
                ->withInput();
        }



        return new OrderResource($order);
    }

    public function destroy(Request $request, Order $order): RedirectResponse
    {
        //$this->authorize('delete', $order);

        try {
            // Delete associated files
            if ($order->landcheckimage) {
                File::delete(public_path($order->landcheckimage));
            }

            if ($order->electronicimage) {
                File::delete(public_path($order->electronicimage));
            }

            if ($order->nationalidimage) {
                File::delete(public_path($order->nationalidimage));
            }

            // Delete the order record
            $order->delete();
        } catch (\Exception $e) {
            return redirect()
                ->route('orders.index')
                ->withErrors(['error' => 'Order deletion failed: ' . $e->getMessage()]);
        }



        return response()->noContent();
    }
}
