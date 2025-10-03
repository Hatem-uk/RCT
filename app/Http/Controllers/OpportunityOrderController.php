<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OpportunityOrderController extends Controller
{
    public function index()
    {
        $opportunities = Order::query()->whereNotNull('opportunity_id')->paginate(10);
        return view('app.opportunity-order.index', compact('opportunities'));
    }

    public function show($id) {
        $opportunity = Order::query()->findOrFail($id);
        return view('app.opportunity-order.show', compact('opportunity'));
    }
}
