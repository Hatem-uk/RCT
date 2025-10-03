<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    use ResponseTrait;

    public function index($sellerId)
    {
        $locale = app()->getLocale();

        $data = Coupon::query()->where('seller_id', $sellerId)->get();

        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
                'discount' => $item->discount,
                'start_date' => $item->start_date,
                'end_date' => $item->end_date,
                'code' => $item->code,
            ];
        });
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "successfully get coupon")
            : $this->errorResponse(null, 500, "error get coupon");
    }
}
