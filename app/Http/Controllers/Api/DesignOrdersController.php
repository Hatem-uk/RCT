<?php

namespace App\Http\Controllers\Api;

use App\Models\Design;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;

class DesignOrdersController extends Controller
{
    public function index(Request $request, Design $design): OrderCollection
    {
        //$this->authorize('view', $design);

        $search = $request->get('search', '');

        $orders = $design
            ->orders()
            ->search($search)
            ->latest()
            ->paginate(15);

        return new OrderCollection($orders);
    }

    public function store(Request $request, Design $design): OrderResource
    {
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
            'sketch_id' => ['nullable', 'exists:sketches,id'],
            'landcheckimage' => ['image', 'max:1024', 'nullable'],
            'preferable_id' => ['nullable', 'exists:preferables,id'],
            'electronicimage' => ['image', 'max:1024', 'required'],
            'receipt_id' => ['nullable', 'exists:receipts,id'],
            'nationalidimage' => ['image', 'max:1024', 'required'],
        ]);
        if ($request->hasFile('landcheckimage')) {
        $uploadedFile = $request->file('landcheckimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/DesignOrders/landcheckimage'), $fileName);
        $validated['landcheckimage'] = 'images/DesignOrders/landcheckimage/' . $fileName;
    }

    if ($request->hasFile('electronicimage')) {
        $uploadedFile = $request->file('electronicimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/DesignOrders/electronicimage'), $fileName);
        $validated['electronicimage'] = 'images/DesignOrders/electronicimage/' . $fileName;
    }

    if ($request->hasFile('nationalidimage')) {
        $uploadedFile = $request->file('nationalidimage');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/DesignOrders/nationalidimage'), $fileName);
        $validated['nationalidimage'] = 'images/DesignOrders/nationalidimage/' . $fileName;
    }
        $order = $design->orders()->create($validated);

        return new OrderResource($order);
    }
}
