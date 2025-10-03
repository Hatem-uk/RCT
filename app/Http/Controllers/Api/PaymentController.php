<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\Payment\PaymentService;
use App\Models\Cart;
use App\Models\LocationOrder;
use App\Models\Order;
use App\Models\PartialPay;
use App\Models\Paymnet;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay(Request $request, $id = null)
    {
 
        if ($request->uuid == true) {
 
            $user = auth()->user();
            $cart = $user->cart;

            if (!$cart || $cart->cartItems->count() == 0) {
                 return response()->json([
                    'message' => 'Cart not found',
                    'status' => 404
                ]);
            }

            $uuid = (string)Str::uuid();

            // Store city, district, and phone in session
            session([
                'city' => $request->city ?? session('city', 'Riyadh'),
                'district' => $request->district ?? session('district', 'Central District'),
                'phone' => $request->phone ?? session('phone', '966565555555'),
                'uuid' => $uuid,
                'user_id' => $user->id,
            ]);

            $orderId = $this->saveOrder($uuid);

 
 

 
            $price = $cart->total+44;
        } else {

            $order = Order::query()->find($id);

            if (!$order) {
                \Log::warning('Order not found', ['order_id' => $id]);
                return response()->json([
                    'message' => 'Order not found',
                    'status' => 404
                ]);
            }

            \Log::info('Order found', ['order_data' => $order]);

            $orderId = "PX" . $order->id;
            $price = $order->cost;

            if (is_null($order->opportunity_id)) {
                \Log::info('Checking for partial payments');

                $payment = $order->partialPays()->where('status', 'pending')->first();
                if (!$payment) {
                    \Log::warning('Admin has not set the amount yet', ['order_id' => $order->id]);
                    return response()->json([
                        'message' => 'Admin has not set the amount yet',
                        'status' => 404
                    ]);
                }
                $orderId = "PY" . $payment->id;
                $price = $payment->paid_amount;

                \Log::info('Partial payment found', ['payment_id' => $payment->id, 'amount' => $price]);
            }

            $user = $order->user;
        }

        \Log::info('Preparing payment data');

        $validatedData = [
            'order_id' => $orderId,
            'order_amount' => $price,
            'order_currency' => 'SAR',
            'order_description' => 'Paying order',
            'payer_first_name' => $user->name ?? 'John',
            'payer_last_name' => $user->name ?? 'Doe',
            'payer_email' => $user->email ?? 'example@example.com',
            'payer_phone' => session('phone')??'+966559689171',
            'payer_ip' => $request->ip(),
            'term_url_3ds' => route('payment.success'),
            'payer_address' => $request->input('payer_address', '123 Street, Riyadh'),
            'payer_country' => $request->input('payer_country', 'SA'),
            'payer_city' => session('city'),
            'payer_district' => session('district'),
            'payer_zip' => $request->input('payer_zip', '12221')
        ];

        \Log::info('Payment data validated', ['validated_data' => $validatedData]);

        try {
            $response = $this->paymentService->initiatePayment($validatedData);
            \Log::info('Payment initiated successfully', ['response' => $response]);

            return response()->json([
                'status' => 'success',
                'data' => $response
            ]);
        } catch (Exception $e) {
            \Log::error('Payment initiation failed', [
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    protected function saveOrder($UUID)
    {
        DB::beginTransaction();
        try {
            $cart = auth()->user()->cart;

            if (!$cart) {
                \Log::error("Cart is empty for user ID: " . auth()->id());
                return;
            }

            // Map cart data to order fields
            $data = [
                'uuid' => $UUID,
                'user_id' => $cart->user_id,
                'coupon_id' => $cart->coupon_id ?? null,
                'seller_id' => $cart->cartItems->first()?->product?->seller_id ?? null,
                'total' => $cart->total,
            ];

            $order = ProductOrder::create($data);
            \Log::info("Order created successfully: " . json_encode($order));

            foreach ($cart->cartItems as $cartItem) {
                $product = Product::query()->findOrFail($cartItem->product_id);
                if ($product->quantity < $cartItem->quantity) {
                    \DB::rollBack();
                    return response()->json('message', 'The number of units required is greater than the number available.');
                }
                $item = ProductOrderItem::create([
                    'product_order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'tax' => $cartItem->tax,
                    'user_id' => $order->user_id,
                    'seller_id' => $product->seller_id,
                    'price' => $cartItem->price,
                    'total' => $cartItem->total,
                ]);
                \Log::info("ProductOrderItem created: " . json_encode($item));
            }

            \Log::info('saved city', [session('city')]);
            \Log::info('saved district', [session('district')]);

            LocationOrder::query()->create([
                'city' => session('city'),
                'district' => session('district'),
                'phone' => session('phone'),
                'product_order_id' => $order->id,
            ]);
            DB::commit();

            return $order->uuid;
        } catch (Exception $e) {
            DB::rollBack();
            \Log::error("Error saving order: " . $e->getMessage());
            \Log::error("Trace: " . $e->getTraceAsString());
            throw $e; // Re-throw if needed
        }
    }

    public function paymentSuccess(Request $request)
    {
        \Log::info("Payment Success" . $request->getContent());

        return view('payment.success', ['status' => 'UNKNOWN']);
    }

    public function paymentCallback(Request $request)
    {

        $data = $request->all();
        Log::info("callback:" . json_encode($data));
        Log::info("callback Request:" . $request);
        $orderId = $data['order_id'];
        $transId = $data['trans_id'];
        $result = $data['result'];
        $status = $data['status'];
        $amount = $data['amount'];
        $currency = $data['currency'];
        $redirectUrl = $data['redirect_url'] ?? null;
        $declineReason = $data['decline_reason'] ?? null;
        // Handle different statuses
        if ($result == 'SUCCESS' && $status == 'SETTLED' || $status == 'PENDING' || $status == 'PREPARE') {
            $this->handleSuccess($orderId, $transId, $amount, $currency);
        } elseif ($result === 'DECLINED') {
            $this->handleDecline($orderId, $transId, $declineReason);
        } elseif ($result === 'REDIRECT') {
            if ($redirectUrl) {
                $this->handleRedirect($orderId, $redirectUrl);
            } else {
                \Log::error("Redirect URL missing for order ID: $orderId");
            }
        } elseif ($status === '3DS') {
            if ($redirectUrl) {
                $this->handle3DS($orderId, $redirectUrl);
            } else {
                \Log::error("3D Secure redirect URL missing for order ID: $orderId");
            }
        } else {
            \Log::error("Unknown payment status: $status for order ID: $orderId");
        }
        $this->savePayments($orderId, $data);
        return response()->json(['message' => 'Callback processed']);
    }

    protected function handleSuccess($orderId, $transId, $amount, $currency)
    {
        Log::info("success :" . $orderId);
        if (preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $orderId)) {
            Log::info("order_ids" . $orderId);
            $order = ProductOrder::where('uuid', $orderId)->first();

            $cart = Cart::query()->where('user_id', $order->user_id)->first();

            foreach ($cart->cartItems as $cartItem) {
                $product = Product::query()->findOrFail($cartItem->product_id);
                $product->decrement('quantity', $cartItem->quantity);
            }

            if ($cart) {

                // Attempt to delete cart items and reset cart total
                $cart->cartItems()->delete(); // Remove all cart items
                $cart->total = 0;       // Reset total price
                $cart->coupon_id = null;       // Reset total price
                $cart->save();


                // Log success
                Log::info('User cart cleared successfully', ['user_id' => auth()->id()]);
            } else {
                // Log if no cart is found
                Log::warning('Cart not found for user', ['user_id' => auth()->id()]);
            }

        } else {
            $orderId = $this->substrIndex($orderId, '');
            // Update the order status to 'paid' and save payment details
            $order = PartialPay::where('id', $orderId)->first();
        }

        Log::info("Product Order Get 1: " . $order);
        if ($order) {
            $order->status = 'paid';

            $order->save();

            \Log::info("Payment successful for order ID: $orderId");
        } else {
            \Log::error("Order not found for order ID: $orderId");
        }
    }

    private function substrIndex($orderId)
    {
        // Check if the string starts with 'PX' or 'PY' and remove the first two characters
        if (substr($orderId, 0, 2) === 'PX' || substr($orderId, 0, 2) === 'PY') {
            $orderId = substr($orderId, 2); // Remove the first two characters
        }
        return $orderId;
    }

    protected function handleDecline($orderId, $transId, $declineReason)
    {
        Log::info("handle declined for order ID: $orderId");
        if (preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $orderId)) {
            Log::info('not save order cart');
        } else {
            $orderId = $this->substrIndex($orderId, '');
            Log::info($orderId);
            // Update the order status to 'paid' and save payment details
            $order = PartialPay::where('id', $orderId)->first();
        }

        Log::info("Product Order Get 2: " . $order);
        if ($order) {
            $order->status = 'fail';
            $order->save();

            \Log::info("Payment declined for order ID: $orderId. Reason: $declineReason");
        } else {
            \Log::error("Order not found for order ID: $orderId");
        }
    }

    protected function handleRedirect($orderId, $redirectUrl)
    {
        // Log redirect URL for further action by the user
        \Log::info("Redirect needed for order ID: $orderId. URL: $redirectUrl");
    }

    protected function handle3DS($orderId, $redirectUrl)
    {
        // Log 3D Secure redirect URL for further action
        \Log::info("3D Secure authentication needed for order ID: $orderId. URL: $redirectUrl");
    }

    public function savePayments($orderId, $data)
    {
        DB::beginTransaction();
        try {
            if (preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $orderId)) {
                DB::beginTransaction();
                try {
                    $ProductOrder = ProductOrder::where('uuid', $orderId)->first();

                    if (!$ProductOrder) {
                        Log::error("ProductOrder not found for UUID: $orderId");
                        return response()->json(['error' => 'ProductOrder not found.'], 404);
                    }

                    Log::info("Start Product Order Save");

                    $payment = new Paymnet(); // Corrected model name
                    $payment->payable_type = ProductOrder::class;
                    $payment->payable_id = $ProductOrder->id;
                    $payment->payment_info = json_encode($data, JSON_THROW_ON_ERROR);

                    try {
                        $payment->saveOrFail();
                        Log::info('Payment processed successfully', ['payment' => $payment->toArray()]);
                    } catch (Throwable $e) {
                        Log::error('Failed to save payment', [
                            'error' => $e->getMessage(),
                            'data' => $payment->toArray(),
                        ]);
                        throw $e;
                    }

                    // Clear the user's cart
                    $cart = Cart::query()->where('user_id', $ProductOrder->user_id)->first();

                    // Log cart details before attempting to clear
                    Log::info('Clearing cart for user', [
                        'user_id' => $cart->user_id,
                        'cart_id' => $cart->id ?? null,
                        'cart_total_price' => $cart->total ?? null,
                    ]);

                    // Clear the cart...
                    // (your cart-clearing logic here)

                    Log::info("End Product Order Save");
                    DB::commit();
                } catch (Exception $e) {
                    DB::rollBack();
                    Log::error("Error saving payment: " . $e->getMessage());
                    return response()->json(['message' => 'Error saving payment: ' . $e->getMessage(), 'status' => 400]);
                }

            } else {
                $orderId = $this->substrIndex($orderId, '');

                $order = Order::find($orderId);

                if (!$order) {
                    \Log::error("Order not found for order ID: $orderId");
                    return;
                }

                $payment = new Paymnet(); // Corrected model name
                $payment->payable_type = Order::class;
                $payment->payable_id = $orderId;
                $payment->payment_info = json_encode($data, JSON_THROW_ON_ERROR);

                try {
                    $payment->saveOrFail();
                    Log::info('Payment processed successfully', ['payment' => $payment->toArray()]);
                } catch (Throwable $e) {
                    Log::error('Failed to save payment', [
                        'error' => $e->getMessage(),
                        'data' => $payment->toArray(),
                    ]);
                    throw $e;
                }

                $order->update(['status' => 'accepted', 'agreement' => 'yes', 'user_status' => 'paid']);
                $order->partialPays()->update(['status' => 'paid']);
                if (!is_null($order->opportunity_id)) {
                    $order->Opportunity->update(['opportunity_count' => $order->Opportunity->opportunity_count - $order->quantity]);
                }

            }
            DB::commit();
            \Log::info("Payment saved for order ID: $orderId");
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error saving payment: ' . $e->getMessage(), 'status' => 400]);
        }
    }

}
