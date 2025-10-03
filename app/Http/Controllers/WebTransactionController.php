<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\PaymentTransaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Services\Payment\PaymentService;

class WebTransactionController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    // Show user's opportunities
    public function showUserOpportunities()
    {
        $user = auth()->user();
        $paymentTransactions = $user->paymentTransactions;



        $opportunities = $paymentTransactions->map(function ($paymentTransaction) {
            return $paymentTransaction->opportunity;
        });
 
        return view('opportunities.user_opportunities', compact('opportunities'));

    }

    // Initiate a payment
    public function pay($id, $count)
    {
        $opportunity = Opportunity::find($id);

        if (!$opportunity) {
            return redirect()->route('user_opportunities')->with('error', 'Opportunity not found');
        }

        if ($count <= 0 || $count > $opportunity->opportunity_count) {
            return redirect()->route('user_opportunities')->with('error', 'Invalid quantity specified');
        }

        $amount = $opportunity->opportunity_price * $count;

        $user = auth()->user();
        $orderId = Str::random(16);

        $paymentParams = [
            'order_id' => $orderId,
            'opportunity_id' => $opportunity->id,
            'order_amount' => $amount,
            'opportunity_count' => $count,
            'order_currency' => 'SAR',
            'order_description' => 'Paying for an opportunity',
            'payer_first_name' => $user->name,
            'payer_email' => $user->email,
            'payer_phone' => '966565555555',
            'payer_ip' => $request->ip(),
            'term_url_3ds' => route('payment.success'),
        ];

        try {
            $response = $this->paymentService->initiatePayment($paymentParams);
            return view('payment.checkout', ['paymentParams' => $paymentParams, 'response' => $response]);
        } catch (\Exception $e) {
            return redirect()->route('opportunities.user_opportunities')->with('error', $e->getMessage());
        }
    }

    // Handle payment success
    public function paymentSuccess(Request $request)
    {
        \Log::info("Payment Success: " . $request->getContent());
        return view('payment.success', ['status' => 'SUCCESS']);
    }

    // Handle payment callback
    public function paymentCallback(Request $request)
    {
        $data = $request->all();
        \Log::info('Payment Callback Data: ', $data);

        $opportunityId = $data['opportunity_id'] ?? null;
        $result = $data['result'] ?? null;
        $status = $data['status'] ?? null;

        if ($result === 'SUCCESS' && in_array($status, ['SETTLED', 'PENDING', 'PREPARE'])) {
            $this->handleSuccess($opportunityId, $data['opportunity_count']);
        } elseif ($result === 'DECLINED') {
            $this->handleDecline($opportunityId, $data['decline_reason']);
        }

        $this->savePayments($opportunityId, $data);
        return redirect()->route('opportunities.user_opportunities')->with('message', 'Payment processed');
    }

    // Handle successful payment
    protected function handleSuccess($opportunityId, $count)
    {
        $opportunity = Opportunity::find($opportunityId);

        if ($opportunity) {
            $opportunity->status = 'paid';
            $opportunity->opportunity_count -= $count;
            $opportunity->save();
        } else {
            \Log::error("Opportunity not found for ID: $opportunityId");
        }
    }

    // Handle declined payment
    protected function handleDecline($opportunityId, $reason)
    {
        $opportunity = Opportunity::find($opportunityId);

        if ($opportunity) {
            $opportunity->status = 'declined';
            $opportunity->save();
        } else {
            \Log::error("Opportunity not found for ID: $opportunityId");
        }
    }

    // Save payment details
    public function savePayments($opportunityId, $data)
    {
        $opportunity = Opportunity::find($opportunityId);

        if ($opportunity) {
            $paymentTransaction = new PaymentTransaction();
            $paymentTransaction->user_id = auth()->user()->id;
            $paymentTransaction->payment_info = json_encode($data);
            $paymentTransaction->order_id = $data['order_id'];
            $paymentTransaction->opportunity_id = $opportunity->id;
            $paymentTransaction->opportunity_count = $data['opportunity_count'];
            $paymentTransaction->order_amount = $data['order_amount'];
            $paymentTransaction->order_currency = $data['order_currency'];
            $paymentTransaction->save();
        }
    }
}
