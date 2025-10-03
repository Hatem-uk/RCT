<?php

namespace App\Http\Controllers;

use App\Models\ProductOrder;
use Illuminate\Support\Facades\Auth;

class SellerCartController extends Controller
{
    public function index()
    {
        $carts = ProductOrder::query()->with(['coupon', 'user'])->paginate(10);
        return view('app.cart.index', compact('carts'));
    }

    public function show($id)
    {
        $cart = ProductOrder::query()->where('id', $id)->with(['coupon', 'user', 'productOrderItems', 'seller'])->first();
        return view('app.cart.show', compact('cart'));
    }
}
