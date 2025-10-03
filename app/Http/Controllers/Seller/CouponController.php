<?php

namespace App\Http\Controllers\Seller;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::query()->where('seller_id', Auth::id())->paginate(50);
        return view('seller.pages.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.pages.coupons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->except('name_ar', 'name_en');
            $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
            $coupon = Coupon::query()->create($data);
            return redirect()->route('seller.coupon.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return redirect()->route('seller.coupon.index')->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Coupon $coupon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coupon $coupon)
    {
        return view('seller.pages.coupons.edit', compact('coupon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coupon $coupon)
    {
        try {
            $data = $request->except('name_ar', 'name_en');
            $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
            $coupon->update($data);
            return redirect()->route('seller.coupon.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return redirect()->route('seller.coupon.index')->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        try {
            if ($coupon->delete()) {
                return redirect()->route('seller.coupon.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return back()->with('alert', Helper::messageError());
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
}
