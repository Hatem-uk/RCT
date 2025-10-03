<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AllOrderController extends Controller
{
    public function index() {
        $orders = Order::query()->orWhereNotNull('opportunity_id')->orderBy('created_at', 'desc')->paginate(10);
        return view('app.all_orders.index', compact('orders'));
    }
}
