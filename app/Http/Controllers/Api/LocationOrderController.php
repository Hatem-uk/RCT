<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LocationOrder;
use App\Models\ProductOrder;
use Illuminate\Http\Request;

class LocationOrderController extends Controller
{
    public function index()
    {
        $locations = LocationOrder::with('productOrder')->get();
        return response()->json($locations, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'product_order_id' => 'required|exists:product_order_items,id',
                        'phone' => 'required|string|max:255',

            
        ]);

        $locationOrder = LocationOrder::create([
            'city' => $request->city,
            'district' => $request->district,
            'product_order_id' => $request->product_order_id,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'message' => 'Location Order created successfully',
            'data' => $locationOrder->load('productOrder')
        ], 201);
    }

    public function show($id)
    {
        $locationOrder = LocationOrder::with('productOrder')->find($id);

        if (!$locationOrder) {
            return response()->json(['message' => 'Location Order not found'], 404);
        }

        return response()->json($locationOrder, 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'product_order_id' => 'required|exists:product_order_items,id',
        ]);

        $locationOrder = LocationOrder::find($id);
        if (!$locationOrder) {
            return response()->json(['message' => 'Location Order not found'], 404);
        }

        $locationOrder->update($request->all());

        return response()->json([
            'message' => 'Location Order updated successfully',
            'data' => $locationOrder->load('productOrder')
        ], 200);
    }

    public function destroy($id)
    {
        $locationOrder = LocationOrder::find($id);
        if (!$locationOrder) {
            return response()->json(['message' => 'Location Order not found'], 404);
        }

        $locationOrder->delete();
        return response()->json(['message' => 'Location Order deleted successfully'], 200);
    }
}

