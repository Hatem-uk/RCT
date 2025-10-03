<?php

namespace App\Http\Controllers\Seller;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductOrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $sellerOrders = auth('seller')->user()->load(['productOrderItems.productOrder']);
        return view('seller.pages.orders.index', compact('sellerOrders'));
    }

    public function changeStatus(Request $request, $id)
    {
        $item = ProductOrderItem::findOrFail($id);
        $item->status = $request->status;
        $item->save();
        return redirect()->route('seller.orders')->with('alert', Helper::messageSuccess('changed'));
    }
}
