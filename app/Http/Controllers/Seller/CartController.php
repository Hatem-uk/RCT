<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = ProductOrder::query()->where('seller_id', Auth::id())->with(['coupon', 'user'])->get();
        return view('seller.pages.cart.index', compact('carts'));
    }

    public function show($id)
    {
        $cart = ProductOrder::query()->where('user_id', Auth::id())->with(['coupon', 'user', 'productOrderItems'])->get();
        return view('app.cart.show', compact('cart'));
    }
}
