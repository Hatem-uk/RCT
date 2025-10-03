<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Mail\OrderCreatedEmail;

use App\Models\Build;
use App\Models\Design;
use App\Models\Sketch;
use App\Models\Receipt;
use Illuminate\View\View;
use App\Models\Areaspace;
use App\Models\Buildtype;
use App\Models\Preferable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File; // Import File facade
use Illuminate\Support\Facades\Storage; // Import Storage facade
use App\Http\Requests\OrderStoreRequest;
use App\Http\Requests\OrderUpdateRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\HouseCreatedEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\DesignAndSketch;
use App\Models\SketchAndDesign;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Order::class);

        $search = $request->get('search', '');

        $orders = Order::query()->WhereNull('opportunity_id')->WhereNull('service_user_id')->WhereNull('service_user_id')->search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

            $designAndSketches = DesignAndSketch::all();
            $sketchesAndDesign = SketchAndDesign::all();
 $preferables = Preferable::all();

        return view('app.orders.index', compact('orders', 'search','designAndSketches','sketchesAndDesign','preferables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Order::class);

        $users = User::pluck('name', 'id');
        $areaspaces = Areaspace::pluck('id', 'id');
        $builds = Build::pluck('name', 'id');
        $buildtypes = Buildtype::pluck('name', 'id');
        $designs = Design::pluck('name', 'id');
        $sketches = Sketch::pluck('name', 'id');
        $preferables = Preferable::pluck('file', 'id');
        $receipts = Receipt::pluck('file', 'id');

        return view(
            'app.orders.create',
            compact(
                'users',
                'areaspaces',
                'builds',
                'buildtypes',
                'designs',
                'sketches',
                'preferables',
                'receipts'
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderStoreRequest $request): RedirectResponse
    {
        // Authorize the action
        //$this->authorize('create', Order::class);

        // Validate request data
        $validated = $request->validated();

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

            // Handle nationalidimage file
            if ($request->hasFile('nationalidimage') && $request->file('nationalidimage')->isValid()) {
                $uploadedFile = $request->file('nationalidimage');
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move($imageDirectory, $imageName);
                $imagePaths['nationalidimage'] = 'images/orders/' . $imageName;
            }

            // Merge file paths into validated data
            $validated = array_merge($validated, $imagePaths);

        } catch (\Exception $e) {
            // Handle file upload error
            return redirect()
                ->back()
                ->withErrors(['error' => 'File upload failed: ' . $e->getMessage()])
                ->withInput();
        }

        // Create order with validated data
        $order = Order::create($validated);
           $toEmail = "apprct.notification@gmail.com";

            $user = Auth::user(); // Get the currently authenticated user
            Mail::to($toEmail)->send(new OrderCreatedEmail(
                "اوردر جديد",
                $user->name,
                $user->email
            ));


        // Redirect to edit page with success message
        return redirect()
            ->route('orders.edit', $order)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    // public function show(Request $request, Order $order): View
    // {
    //     //$this->authorize('view', $order);

    //     return view('app.orders.show', compact('order'));
    // }
        public function show(Order $order): View
{
    // Authorize the user to view the order
    //$this->authorize('view', $order);

     $designAndSketches = DesignAndSketch::all();
            $sketchesAndDesign = SketchAndDesign::all();
    $preferables = Preferable::where('orderNumber', $order->number)->first();

    // Log the order details for debugging purposes
    Log::info('Showing order ID ' . $order->id . ' with the following data:', $order->toArray());

    return view('app.orders.show', compact('order', 'designAndSketches', 'sketchesAndDesign', 'preferables'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Order $order): View
    {
        //$this->authorize('update', $order);

        $users = User::pluck('name', 'id');
        $areaspaces = Areaspace::pluck('id', 'id');
        $builds = Build::pluck('name', 'id');
        $buildtypes = Buildtype::pluck('name', 'id');
        $designs = Design::pluck('name', 'id');
        $sketches = Sketch::pluck('name', 'id');
        $preferables = Preferable::pluck('file', 'id');
        $receipts = Receipt::pluck('file', 'id');

        return view(
            'app.orders.edit',
            compact(
                'order',
                'users',
                'areaspaces',
                'builds',
                'buildtypes',
                'designs',
                'sketches',
                'preferables',
                'receipts'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
  public function update(OrderUpdateRequest $request, Order $order): RedirectResponse
{
    //$this->authorize('update', $order);

    $validated = $request->validated();
    $imagePaths = [];

    try {
        \Log::info('Updating order with data:', $request->all());
        $imageDirectory = public_path('images/orders');
        if (!File::exists($imageDirectory)) {
            File::makeDirectory($imageDirectory, 0755, true);
        }

        $imageFields = ['landcheckimage', 'electronicimage', 'nationalidimage'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                if ($order->$field && File::exists(public_path($order->$field))) {
                    File::delete(public_path($order->$field));
                }
                $uploadedFile = $request->file($field);
                $imageName = time() . '_' . $uploadedFile->getClientOriginalName();
                $uploadedFile->move($imageDirectory, $imageName);
                $imagePaths[$field] = 'images/orders/' . $imageName;
                \Log::info("Successfully uploaded {$field}: {$imageName}");
            }
        }

        $validated = array_merge($validated, $imagePaths);
        \Log::info('Updating order with validated data:', $validated);
        $order->update($validated);
        \Log::info('Order updated successfully:', [$order]);
    } catch (\Exception $e) {
        \Log::error('File update error: ' . $e->getMessage());
        return redirect()
            ->back()
            ->withErrors(['error' => 'File update failed: ' . $e->getMessage()])
            ->withInput();
    }

    return redirect()
        ->route('orders.edit', $order)
        ->withSuccess(__('crud.common.saved'));
}


    /**
     * Remove the specified resource from storage.
     */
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

        return redirect()
            ->route('orders.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
