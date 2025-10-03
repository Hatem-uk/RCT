<?php

namespace App\Http\Controllers\Api;

use App\Models\Preferable;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;

class PreferableOrdersController extends Controller
{
    public function index(
        Request $request,
        Preferable $preferable
    ): OrderCollection {
        //$this->authorize('view', $preferable);

        $search = $request->get('search', '');

        $orders = $preferable
            ->orders()
            ->search($search)
            ->latest()
            ->paginate();

        return new OrderCollection($orders);
    }

    public function store(
        Request $request,
        Preferable $preferable
    ): OrderResource {
        //$this->authorize('create', Order::class);

        $validated = $request->validate([
            'cost' => ['nullable', 'numeric'],
            'lat' => ['nullable', 'numeric'],
            'long' => ['nullable', 'numeric'],
            'location' => ['nullable', 'max:255', 'string'],
            'status' => ['required', 'in:pending,canceled,accepted'],
            'agreement' => ['required', 'in:no,yes,pending'],
            'number' => ['required', 'max:255', 'string'],
            'user_id' => ['nullable', 'exists:users,id'],
            'areaspace_id' => ['nullable', 'exists:areaspaces,id'],
            'build_id' => ['nullable', 'exists:builds,id'],
            'buildtype_id' => ['nullable', 'exists:buildtypes,id'],
            'design_id' => ['nullable', 'exists:designs,id'],
            'sketch_id' => ['nullable', 'exists:sketches,id'],
            'landcheckimage' => ['image', 'max:1024', 'nullable'],
            'electronicimage' => ['image', 'max:1024', 'required'],
            'receipt_id' => ['nullable', 'exists:receipts,id'],
            'nationalidimage' => ['image', 'max:1024', 'required'],
        ]);

       if ($request->hasFile('landcheckimage')) {
        $uploadedFile = $request->file('landcheckimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/PreferableOrders/landcheckimage'), $fileName);
        $validated['landcheckimage'] = 'images/PreferableOrders/landcheckimage/' . $fileName;
    }

    if ($request->hasFile('electronicimage')) {
        $uploadedFile = $request->file('electronicimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/PreferableOrders/electronicimage'), $fileName);
        $validated['electronicimage'] = 'images/PreferableOrders/electronicimage/' . $fileName;
    }

    if ($request->hasFile('nationalidimage')) {
        $uploadedFile = $request->file('nationalidimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/PreferableOrders/nationalidimage'), $fileName);
        $validated['nationalidimage'] = 'images/PreferableOrders/nationalidimage/' . $fileName;
    }

        $order = $preferable->orders()->create($validated);

        return new OrderResource($order);
    }
}
