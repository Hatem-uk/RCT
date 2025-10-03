<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GetOrderController extends Controller
{
    public function orders(): \Illuminate\Http\JsonResponse
    {
        $products = ProductOrder::query()->where('user_id', Auth::id())->with(['productOrderItems', 'productOrderItems.product.seller', 'user', 'locationOrders', 'payments'])->get();
        $opportunities = Order::query()->where('user_id', Auth::id())->whereNotNull('opportunity_id')->with(['Opportunity', 'payments', 'user', 'payments'])->get();
        $service = Order::query()->where('user_id', Auth::id())->whereNotNull('service_user_id')->with(['serviceUser.service.user', 'payments', 'partialPays', 'user', 'payments'])->get();
        $orders = Order::query()->where('user_id', Auth::id())->whereNull('service_user_id')->whereNull('opportunity_id')->with(['serviceUser.service.user', 'payments', 'partialPays', 'user', 'payments'])->get();
        return response()->json([
            'products' => $products,
            'opportunities' => $opportunities,
            'service' => $service,
            'orders' => $orders,
        ], 200, ['Content-Type' => 'application/json; charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function bestSellerProduct()
    {
        $bestSellingProducts = ProductOrderItem::select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->take(10)
            ->get();

        $products = Product::whereIn('id', $bestSellingProducts->pluck('product_id'))->get();

        return response()->json([
            'best_seller_products' => $products,
        ], 200, ['Content-Type' => 'application/json; charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }
    
    public function invoiceOrder(Request $request) {
        if ($request->keys == 'opportunity') {
                $query = Order::query()->where('user_id', Auth::id())->where('id', $request->id)->with(['Opportunity', 'payments', 'user', 'payments'])->latest();
            } elseif($request->keys == 'service_user') {
                $query = Order::query()->where('user_id', Auth::id())->where('id', $request->id)->with(['serviceUser.service.user', 'payments', 'partialPays', 'user', 'payments'])->latest();
    
            } elseif($request->keys == 'order') {
                $query = Order::query()->where('user_id', Auth::id())->where('id', $request->id)->with(['serviceUser.service.user', 'payments', 'partialPays', 'user', 'payments'])->latest();
                
            } elseif($request->keys == 'product') {
                $query = ProductOrder::query()->where('user_id', Auth::id())->where('id', $request->id)->with(['productOrderItems', 'productOrderItems.product.seller', 'user', 'locationOrders', 'payments'])->latest();
                
            } else {
                return response()->json([
                'message' => "Not found invoice data",
            ], 404, ['Content-Type' => 'application/json; charset=utf-8'], JSON_UNESCAPED_UNICODE);
        }
        
        
        $data = $query->first();
        
        return response()->json([
            'data' => $data,
        ], 200, ['Content-Type' => 'application/json; charset=utf-8'], JSON_UNESCAPED_UNICODE);
    }
}
