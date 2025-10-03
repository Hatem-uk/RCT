<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PartialPay;
use App\Traits\NewFirebaseTrait;
use Illuminate\Http\Request;

class PartialPaymentsController extends Controller
{

    use  NewFirebaseTrait;

    public function index($payableId)
    {
        $payable = Order::query()->findOrFail($payableId); // Can be an Order or Project
        $partialPays = $payable->partialPays; // Fetch polymorphic relationship

        return view('payment.partial.index', compact('partialPays', 'payable'));
    }

    // Store a new partial payment
    public function store(Request $request, $payableId)
    {
        $payable = Order::findOrFail($payableId); // Find the payable entity


            // Calculate the total amount already paid
            $totalPaid = $payable->partialPays()->where('status', 'paid')->sum('paid_amount');
            // Calculate remaining amount
            $remainingAmount = $payable->cost - $totalPaid;
            $pending = $payable->partialPays()->where('status', 'pending')->first();
            // Validate the input
            $request->validate(['paid_amount' => 'required|numeric|min:0',]);

            // Check if the new payment exceeds the remaining amount
            if ($request->input('paid_amount') > $remainingAmount) {
                return redirect()->back()->withErrors(['message' => 'Payment exceeds the remaining amount.']);
            }
            if ($pending) {
                return redirect()->back()->withErrors(['message' => 'there is a payment not completed yet.']);
            }
            // Create a new partial payment
            $partialPay = new PartialPay();
            $partialPay->paid_amount = $request->input('paid_amount');
            $payable->partialPays()->save($partialPay); // Save using morph relationship


            if ($payable->user) {

                $this->sendFcmNotification($payable->user, 'please procced to paymnent', ' Payment Received', $payable, 'order_pay', true);
            }
            return redirect()->back()->with('success', 'Partial payment added successfully.');
    }
}
