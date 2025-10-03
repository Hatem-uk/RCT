<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $payments = \App\Models\Paymnet::query()->with('payable')->paginate(10);
        return view('app.invoices.index', compact('payments'));
    }
}
