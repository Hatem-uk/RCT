<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    // Get the cart for the authenticated user
    public function getCart()
    {
        $cart = Cart::with('cartItems.product')->where('user_id', auth()->id())->first();
        if (!$cart) {
            return response()->json(['message' => 'Cart is empty'], 404);
        }

        \Log::info($cart);

        return response()->json($cart);
    }

    public function addItem(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        // Retrieve the cart for the authenticated user
        // If cart does not exist, create a new cart
        $cart = Cart::query()->where('user_id', Auth::id())->first();


        if (!$cart) {
            // If no cart exists for the user, create a new one
            $cart = new Cart();
            $cart->user_id = Auth::id();
            $cart->save(); // Save the newly created cart
        }

        // Fetch the product and coupon details
        $product = Product::findOrFail($request->product_id);
        
        if ($product->quantity < $request->quantity) {
            return response()->json(['message' => "The number of units required is greater than the number available."]);
        }

        // Check if the item already exists in the cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();
// Calculate tax
        $priceProduct = $request->quantity * $product->price;
        $taxAmount = $product->tax* $request->quantity;

// Ensure discounts are applied correctly

        $productDiscount = $product->discount ?? 0;

// Calculate total price (after applying discounts)
        $totalPrice = $product->price*$request->quantity ;

        if ($cartItem) {
            // Update existing cart item
            $cartItem->quantity = $request->quantity;
            $cartItem->price = $product->price;
            $cartItem->total = $product->price*$request->quantity ;
            $cartItem->tax = $taxAmount;
            $cartItem->save();

            $message = 'Item quantity updated in cart';
        } else {
            // Create new cart item
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'total' => $product->price*$request->quantity ,
                'tax' => $taxAmount,
            ]);

            $message = 'Item added to cart';
        }

// Ensure the cart's total price is updated
        $cart->total = $cart->cartItems->sum('total');
        $cart->save();

        // Update the cart's total price
        $cart->total = $cart->cartItems->sum('total');
        $cart->save();

        // Return the response
        return response()->json(['message' => $message, 'cart' => $cart]);
    }


    // Remove item from the cart
    public function removeItem($itemId)
    {
        $cartItem = CartItem::findOrFail($itemId);
        $cart = $cartItem->cart;

        // Remove the item from the cart
        $cartItem->delete();

        // Update the cart's total price
        $cart->total = $cart->items ? $cart->items->sum('total') : 0;
        $cart->save();

        return response()->json(['message' => 'Item removed from cart', 'cart' => $cart]);
    }

    // Clear the cart
    public function clearCart()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart is already empty'], 404);
        }

        $cart->items()->delete();
        $cart->total_price = 0;
        $cart->save();

        return response()->json(['message' => 'Cart cleared', 'cart' => $cart]);
    }
    // function to delete all items insde cart i use clearCartItems And clearAllCart
public function clearCartItems()
{
    $this->cartItems()->delete();
    $this->update(['total_price' => 0]);
}
public function clearAllCart(Request $request)
{
    $userId = auth()->id(); // Get the authenticated user's ID

    if (!$userId) {
        return response()->json(['message' => 'User not authenticated'], 401);
    }

    Cart::clearCartItems($userId);

    return response()->json(['message' => 'Cart cleared successfully']);
}


    public function addCouponToCart(Request $request)
    {
        $request->validate([
            'code' => 'sometimes|nullable|exists:coupons,code'
        ]);

        $cart = Cart::query()->where('user_id', Auth::id())->first();

        if (!$cart) {
            return response()->json(['message' => 'Cart is already empty'], 404);
        }

        if ($cart->coupon_id != null) {
            return response()->json(['message' => 'Coupon already used'], 404);
        }

        if (!$cart) {
            return response()->json(['message' => 'Cart not found'], 404);
        }

        $coupon = $request->code ? Coupon::where('code', $request->code)->first() : null;

        if ($coupon) {
            $productOrder = ProductOrder::query()
                ->where('user_id', Auth::id())
                ->where('coupon_id', $coupon->id)
                ->first();


            if ($productOrder) {
                return response()->json(['message' => 'You have already used this coupon'], 400);
            }

            $discountAmount =  $cart->total - ($cart->total * (int) $coupon->discount / 100);
            $cart->update([
                'total' => max(0, $discountAmount),
                'coupon_id' => $coupon->id,
                'new_price' => max(0, $discountAmount),
            ]);

            return response()->json([
                'message' => 'Coupon applied successfully',
                'new_total' => $cart->total,
            ]);
        }

        return response()->json(['message' => 'Invalid coupon'], 400);
    }

}
