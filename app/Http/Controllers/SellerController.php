<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Category;
use App\Models\CategorySellers;
use App\Models\City;
use App\Models\Seller;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sellers = Seller::query()->orderByDesc('created_at')->paginate(50);
        return view('app.sellers.index', compact('sellers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::query()->active()->pluck('name', 'id');
        $cities = City::query()->get();
        return view('app.sellers.create', compact('categories', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = self::checkData($request);
            $data['password'] = Hash::make($data['password']);
            $seller = Seller::query()->create($data);
            $seller->categories()->sync($request->input('category_id', []));
            return redirect()->route('sellers.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Seller $seller)
    {
        return view('app.sellers.show', compact('seller'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Seller $seller)
    {
        $categories = Category::query()->active()->pluck('name', 'id');
        $cities = City::query()->get();
        return view('app.sellers.edit', compact('seller', 'categories', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seller $seller)
    {
        try {
            $data = self::checkData($request);
            $data['password'] = !empty($request->password) ? Hash::make($request->password) : null;
            if (is_null($data['password'])) {
                unset($data['password']);
            }
            $seller->update($data);
            $seller->categories()->sync($request->input('category_id', []));
            return redirect()->route('sellers.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seller $seller)
    {
        try {
            if ($seller->delete()) {
                return redirect()->route('sellers.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return back()->with('alert', Helper::messageError());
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

    public function category($sellerId)
    {
        $category = Seller::query()->findOrFail($sellerId)?->categories ?? [];
        return response()->json(['data' => $category, 'status' => 200, 'msg' => "success"]);
    }

    public function subCategories($categoryId)
    {
        $subCategories = SubCategory::query()->active()->where('category_id', $categoryId)->get();
        return response()->json(['data' => $subCategories, 'status' => 200, 'msg' => "success"]);

    }
}
