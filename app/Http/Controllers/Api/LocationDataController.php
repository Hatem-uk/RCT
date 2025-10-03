<?php
namespace App\Http\Controllers\Api;

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\LocationData;
use Illuminate\Http\Request;

class LocationDataController extends Controller
{
    /**
     * Store location data for a specific cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $cartId
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, $cartId)
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'shipping_method' => 'required|string|max:255',
        ]);

        $cart = Cart::find($cartId);

        if (!$cart) {
            return response()->json($this->messageError(__('messages.cart_not_found')), 404);
        }

        if ($cart->locationData) {
            return response()->json($this->messageError(__('messages.location_data_already_exists')), 400);
        }

        LocationData::create([
            'cart_id' => $cartId,
            'city' => $request->city,
            'district' => $request->district,
            'shipping_method' => $request->shipping_method,
        ]);

        return response()->json($this->messageSuccess(__('messages.location_data_created')), 201);
    }

    /**
     * Retrieve cart data with its location data.
     *
     * @param  int  $cartId
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($cartId)
    {
        $cart = Cart::find($cartId);

        if (!$cart) {
            return response()->json($this->messageError(__('messages.cart_not_found')), 404);
        }

        $locationData = LocationData::where('cart_id', $cartId)->first();

        if (!$locationData) {
            return response()->json($this->messageError(__('messages.location_data_not_found')), 404);
        }

        return response()->json([
            'data' => [
                'cart' => $cart,
                'location_data' => $locationData,
            ],
            'message' => __('messages.success'),
        ], 200);
    }

    /**
     * Helper method for success message.
     *
     * @param  string  $message
     * @return array
     */
    public static function messageSuccess($message)
    {
        return [
            'type' => 'success',
            'title' => __('Success!'),
            'message' => $message,
        ];
    }

    /**
     * Helper method for error message.
     *
     * @param  string  $message
     * @return array
     */
    public static function messageError($message)
    {
        return [
            'type' => 'error',
            'title' => __('Error!'),
            'message' => $message,
        ];
    }
}
