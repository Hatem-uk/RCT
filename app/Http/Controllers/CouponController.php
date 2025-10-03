<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Coupon;
use App\Models\Seller;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coupons = Coupon::query()->paginate(50);
        return view('app.coupons.index', compact('coupons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->except('name_ar', 'name_en');
            $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
            if (isset($request->seller_id)) {
                foreach ($data['seller_id'] as $key => $value) {
                    $data['seller_id'] = $value;
                    $coupon = Coupon::query()->create($data);
                }
            } else {
                $coupon = Coupon::query()->create($data);
            }
            return redirect()->route('coupons.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return redirect()->route('coupons.index')->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sellers = Seller::query()->where('status', 'approved')->pluck('name', 'id');
        return view('app.coupons.create', compact('sellers'));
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
        $sellers = Seller::query()->where('status', 'approved')->pluck('name', 'id');
        return view('app.coupons.edit', compact('coupon', 'sellers'));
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
            return redirect()->route('coupons.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return redirect()->route('coupons.index')->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coupon $coupon)
    {
        try {
            if ($coupon->delete()) {
                return redirect()->route('coupons.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return back()->with('alert', Helper::messageError());
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
}
