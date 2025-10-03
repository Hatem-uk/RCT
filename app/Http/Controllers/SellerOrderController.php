<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductOrderItem;
use Illuminate\Http\Request;

class SellerOrderController extends Controller
{
    public function index()
    {
        $sellerOrders = ProductOrderItem::with(['product', 'productOrder', 'user'])
            ->whereHas('productOrder', function ($query) {
                $query->where('status', 'paid');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('app.seller_orders.index', compact('sellerOrders'));
    }

    public function show($id) {
        $item = ProductOrderItem::where('id',$id)->with(['product', 'ProductOrder', 'user'])->first();
        return view('app.seller_orders.show', compact('item'));
    }
}
