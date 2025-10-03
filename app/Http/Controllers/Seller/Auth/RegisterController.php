<?php

namespace App\Http\Controllers\Seller\Auth;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        try {
            if ($request->isMethod('post')) {
                $data = self::checkData($request);
                $data['password'] = Hash::make($data['password']);
                $seller = Seller::query()->create($data);
                $seller->categories()->sync($request->input('category_id', []));
                return redirect()->route('seller.login')->with('alert', Helper::messageSuccess('created'));
            }
            $categories = Category::query()->pluck('name', 'id');
            return view('seller.auth.register', compact('categories'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData($request)
    {
        $data = $request->except('name_ar', 'name_en');
        $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
        $data['neighborhood'] = Helper::translateData($request, 'neighborhood_ar', 'neighborhood_en');
        if ($request->hasFile('logo')) {
            $data['logo'] = Helper::uploadFile($request->file('logo'), 'sellers');
        }
        if ($request->hasFile('tax_certificate')) {
            $data['tax_certificate'] = Helper::uploadFile($request->file('tax_certificate'), 'sellers');
        }
        if ($request->hasFile('commercial_register')) {
            $data['commercial_register'] = Helper::uploadFile($request->file('commercial_register'), 'sellers');
        }
        return $data;
    }
}
