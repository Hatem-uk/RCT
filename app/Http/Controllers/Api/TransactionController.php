<?php

namespace App\Http\Controllers\Api;

use App\Models\Opportunity;
use App\Models\Payment; // Ensure correct model name for payments
 use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Services\Payment\PaymentService;
use App\Models\PaymentTransaction; // Ensure correct model import
    use Illuminate\Support\Str;
 use Illuminate\Support\Facades\Log; // Import Log facade for logging

class TransactionController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

 public function showDetails($user_id, $opportunity_id)
    {
        // Fetch the PaymentTransaction record along with OperUserDetail
        $transaction = PaymentTransaction::where('user_id', $user_id)
            ->where('opportunity_id', $opportunity_id)
            ->with('operUserDetail') // Load related OperUserDetail
            ->first();

        // Check if the transaction exists
        if (!$transaction || !$transaction->operUserDetail) {
            return redirect()->back()->withErrors(['error' => 'No details found for the specified User and Opportunity.']);
        }

        // Pass the data to the view
        return view('oper-user-detail', compact('transaction'));
    }
    /**
     * Initiate payment for an opportunity
     */
    public function getUsersByOpportunity($id)
    {
        // Find the opportunity by ID
        $opportunity = Opportunity::find($id);

        if (!$opportunity) {
            return response()->json([
                'status' => 'error',
                'message' => 'الفرصة غير موجودة.',
            ], 404);
        }

        // Retrieve users who have successful payments for this opportunity
        $users = PaymentTransaction::where('opportunity_id', $id)->get();
        if ($users->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على مدفوعات ناجحة لهذه الفرصة.',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $users,
        ]);
    }

    public function userOpportunities(Request $request)
    {
        // Get the authenticated user
        $user = auth()->user();

        // Retrieve all the payment transactions related to the user
        $paymentTransactions = $user->paymentTransactions;

        if ($paymentTransactions->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'لم يتم العثور على فرص مشتراة.',
            ]);
        }

        // Optionally, include opportunity details with each transaction
        $opportunities = $paymentTransactions->map(function ($paymentTransaction) {
            return $paymentTransaction->opportunity;
        });

        return response()->json([
            'status' => 'success',
            'data' => $opportunities,
        ]);
    }

    public function showUserOpportunities()
    {
        $user = auth()->user();
        $paymentTransactions = $user->paymentTransactions;

        if ($paymentTransactions->isEmpty()) {
            return view('user_opportunities', [
                'opportunities' => collect(),
            ]);
        }

        // Retrieve the related opportunities for the user
        $opportunities = $paymentTransactions->map(function ($paymentTransaction) {
            return $paymentTransaction->opportunity;
        });

        return view('user_opportunities', [
            'opportunities' => $opportunities,
        ]);
    }

    // public function pay(Request $request, $id, $count)
    // {
    //     // Find the opportunity by ID
    //     $opportunity = Opportunity::find($id);

    //     if (!$opportunity) {
    //         return response()->json([
    //             'message' => 'الفرصة غير موجودة',
    //             'status' => 404,
    //         ]);
    //     }

    //     // Validate the count (e.g., make sure it is a positive number and does not exceed available stock)
    //     if ($count <= 0) {
    //         return response()->json([
    //             'message' => 'الكمية المحددة غير صحيحة',
    //             'status' => 400,
    //         ]);
    //     }

    //     if ($count > $opportunity->opportunity_count) {
    //         return response()->json([
    //             'message' => 'الكمية المطلوبة تتجاوز الكمية المتوفرة',
    //             'status' => 400,
    //         ]);
    //     }

    //     // Calculate the amount from the opportunity price and requested count
    //     $amount = $opportunity->opportunity_price * $count;

    //     $user = auth()->user(); // Assuming user is authenticated

    //     // Generate a random order_id (16 characters long)
    //     $orderId = Str::random(16); // Random 16-character string for the order ID

    //     // Payment parameters with the generated random order_id
    //     $paymentParams = [
    //         'order_id' => $orderId, // Use the random order_id
    //         'opportunity_id' => $opportunity->id,
    //         'order_amount' => $amount,
    //         'opportunity_Count' =>  $count,
    //         'order_currency' => 'SAR',

    //         'order_description' => 'الدفع لفرصة',
    //         'payer_first_name' => $user->name ?? 'John',
    //         'payer_last_name' => $user->name ?? 'Doe',
    //         'payer_email' => $user->email ?? 'example@example.com',
    //         'payer_phone' => '966565555555',
    //         'payer_ip' => $request->ip(),
    //         'term_url_3ds' => route('payment.success'),
    //         'payer_address' => $request->input('payer_address', '123 Street, Riyadh'),
    //         'payer_country' => $request->input('payer_country', 'SA'),
    //         'payer_city' => $request->input('payer_city', 'Riyadh'),
    //         'payer_zip' => $request->input('payer_zip', '12221'),
    //     ];

    //     try {
    //         // Initiate payment using the service
    //         $response = $this->paymentService->initiatePayment($paymentParams);

    //         return response()->json([
    //             'status' => 'success',
    //             'data' => $response,
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => $e->getMessage(),
    //         ]);
    //     }
    // }
    
    
 public function pay(Request $request, $id, $count)
    {
        $opportunity = Opportunity::find($id);

        if (!$opportunity) {
            return response()->json(['message' => 'الفرصة غير موجودة', 'status' => 404]);
        }

        if ($count <= 0 || $count > $opportunity->opportunity_count) {
            return response()->json([
                'message' => $count <= 0
                    ? 'الكمية المحددة غير صحيحة'
                    : 'الكمية المطلوبة تتجاوز الكمية المتوفرة',
                'status' => 400,
            ]);
        }

        $amount = $opportunity->opportunity_price * $count;
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'يجب تسجيل الدخول لإكمال الدفع', 'status' => 401]);
        }

        $orderId = Str::random(16);

        $paymentParams = [
            'order_id' => $orderId,
            'opportunity_id' => $opportunity->id,
            'order_amount' => $amount,
            'opportunity_count' => $count,
            'order_currency' => 'SAR',
            'order_description' => 'الدفع لفرصة',
            'payer_first_name' => $user->name ?? 'John',
            'payer_last_name' => $user->name ?? 'Doe',
            'payer_email' => $user->email ?? 'example@example.com',
            'payer_phone' => '966565555555',
            'payer_ip' => $request->ip(),
            'term_url_3ds' => route('payment.success'),
            'payer_address' => $request->input('payer_address', '123 Street, Riyadh'),
            'payer_country' => $request->input('payer_country', 'SA'),
            'payer_city' => $request->input('payer_city', 'Riyadh'),
            'payer_zip' => $request->input('payer_zip', '12221'),
        ];

        try {
            Log::info('Initiating payment with params: ', $paymentParams);

            $response = $this->paymentService->initiatePayment($paymentParams);

            Log::info('Payment response: ', (array) $response);

            $opportunity->opportunity_count -= $count;
            $opportunity->save();

            return response()->json([
                'status' => 'success',
                'data' => $response,
            ]);
        } catch (\Exception $e) {
            Log::error('Payment error: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء معالجة الدفع. الرجاء المحاولة مرة أخرى.',
            ]);
        }
    }

    /**
     * Initiate payment.
     */
     public function paymentCallback(Request $request)
    {
        $data = $request->all();
        \Log::info("Payment Callback Data: ", $data);

        // Extract data from payment gateway response
        $orderId = $data['order_id'] ?? null;
        $transId = $data['trans_id'] ?? null;
        $result = $data['result'] ?? null;
        $status = $data['status'] ?? null;
        $amount = $data['amount'] ?? null;
        $currency = $data['currency'] ?? null;
        $declineReason = $data['decline_reason'] ?? null;
        $redirectUrl = $data['redirect_url'] ?? null;

        // Log the response for debugging
        \Log::info("Payment Callback - Order ID: $orderId, Status: $status, Result: $result");

        // Handle the different payment results
        if ($result == 'SUCCESS' && ($status == 'SETTLED' || $status == 'PENDING' || $status == 'PREPARE')) {
            $this->handleSuccess($orderId, $transId, $amount, $currency);
        } elseif ($result === 'DECLINED') {
            $this->handleDecline($orderId, $transId, $declineReason);
        } elseif ($result === 'REDIRECT') {
            $this->handleRedirect($orderId, $redirectUrl);
        } elseif ($status === '3DS') {
            $this->handle3DS($orderId, $redirectUrl);
        } else {
            \Log::error("Unknown payment status for order ID: $orderId. Status: $status, Result: $result");
        }

        // Save payment details
        $this->savePayment($orderId, $data);

        return response()->json(['message' => 'Payment callback processed successfully']);
    }

    protected function handleSuccess($orderId, $transId, $amount, $currency)
    {
        // Find the order using the order ID and update the status
        $order = Opportunity::where('order_id', $orderId)->first();

        if ($order) {
            $order->status = 'paid'; // Update the status to 'paid'
            $order->transaction_id = $transId;
            $order->amount_paid = $amount;
            $order->currency = $currency;
            $order->save();

            Log::info("Payment successful for order ID: $orderId, Transaction ID: $transId");
        } else {
            Log::error("Order not found for order ID: $orderId");
        }
    }

    protected function handleDecline($orderId, $transId, $declineReason)
    {
        // Find the order and update the status to 'declined'
        $order = Opportunity::where('order_id', $orderId)->first();

        if ($order) {
            $order->status = 'declined'; // Update status to 'declined'
            $order->transaction_id = $transId;
            $order->decline_reason = $declineReason;
            $order->save();

            Log::info("Payment declined for order ID: $orderId. Reason: $declineReason");
        } else {
            Log::error("Order not found for order ID: $orderId");
        }
    }

    protected function handleRedirect($orderId, $redirectUrl)
    {
        // Log the redirect URL for further user action
        Log::info("Redirect URL provided for order ID: $orderId. URL: $redirectUrl");
    }

    protected function handle3DS($orderId, $redirectUrl)
    {
        // Log the 3D Secure redirect URL
        Log::info("3D Secure authentication needed for order ID: $orderId. Redirect URL: $redirectUrl");
    }

    protected function savePayment($orderId, $data)
    {
        // Find the associated opportunity (order)
        $order = Opportunity::where('order_id', $orderId)->first();

        if ($order) {
            $payment = new PaymentTransaction();
            $payment->payment_info = json_encode($data);
            $payment->order_id = $order->id;
            $payment->status = $data['result'] ?? 'unknown';
            $payment->transaction_id = $data['trans_id'] ?? null;
            $payment->amount = $data['amount'] ?? 0;
            $payment->currency = $data['currency'] ?? 'SAR';
            $payment->save();

            Log::info("Payment details saved for order ID: $orderId");
        } else {
            Log::error("Order not found when saving payment details for order ID: $orderId");
        }
    }
    public function initiatePayment(array $params)
    {
        try {
            $response = Http::post('https://payment-gateway.example.com/api/pay', $params);

            if ($response->failed()) {
                throw new \Exception('Payment gateway returned an error: ' . $response->body());
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Payment gateway error: ' . $e->getMessage());
            throw $e;
        }
    }
}
