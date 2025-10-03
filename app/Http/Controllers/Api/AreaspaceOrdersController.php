<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\Areaspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;

class AreaspaceOrdersController extends Controller
{
    public function index(
        Request $request,
        Areaspace $areaspace
    ): OrderCollection {
        //$this->authorize('view', $areaspace);

        $search = $request->get('search', '');

        $orders = $areaspace
            ->orders()
            ->search($search)
            ->latest()
            ->paginate();

        return new OrderCollection($orders);
    }

    public function store(Request $request, Areaspace $areaspace): OrderResource
    {
       // Log::info(['API areaspace Method Called', $request->all()]);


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
            'build_id' => ['nullable', 'exists:builds,id'],
            'buildtype_id' => ['nullable', 'exists:buildtypes,id'],
            'design_id' => ['nullable', 'exists:designs,id'],
            'sketch_id' => ['nullable', 'exists:sketches,id'],
            'landcheckimage' => ['image', 'max:1024', 'nullable'],
            'preferable_id' => ['nullable', 'exists:preferables,id'],
            'electronicimage' => ['image', 'max:1024', 'required'],
            'receipt_id' => ['nullable', 'exists:receipts,id'],
            'nationalidimage' => ['image', 'max:1024', 'required'],
        ]);

        if ($request->hasFile('landcheckimage')) {
            $validated['landcheckimage'] = $request
                ->file('landcheckimage')
                ->store('public');
        }

        if ($request->hasFile('electronicimage')) {
            $validated['electronicimage'] = $request
                ->file('electronicimage')
                ->store('public');
        }

        if ($request->hasFile('nationalidimage')) {
            $validated['nationalidimage'] = $request
                ->file('nationalidimage')
                ->store('public');
        }

        $order = $areaspace->orders()->create($validated);

        return new OrderResource($order);
    }
}
