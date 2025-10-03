<?php

namespace App\Http\Controllers\Seller;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::query()->where('seller_id', auth()->id())->paginate(50);
        return view('seller.pages.products.index', compact('products'));
    }

    public function create() {
        $cities = City::query()->get();

        return view('seller.pages.products.create', compact('cities'));
    }
    public function store(Request $request) {
        try {
            $data = self::checkData($request);
            $products = Product::query()->create($data);
            return redirect()->route('seller.products.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
    public function show(string $id) {
//
    }
    public function edit(Product $product)
    {
        $sellers = Seller::query()->pluck('name', 'id');
        $cities = City::query()->get();
        return view('seller.pages.products.edit', compact('product', 'sellers', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $data = self::checkData($request);
            $product->update($data);
            return redirect()->route('seller.products.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            if ($product->delete()) {
                return redirect()->route('seller.products.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return back()->with('alert', Helper::messageError());
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData($request)
    {
        $data = $request->except('name_ar', 'name_en', 'description_ar', 'description_en');
        $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
        if ($request->hasFile('image')) {
            $data['image'] = Helper::uploadFile($request->file('image'), 'products');
        }
            if ($request->hasFile('image1')) {
            $data['image1'] = Helper::uploadFile($request->file('image1'), 'products');
        } if ($request->hasFile('image2')) {
            $data['image2'] = Helper::uploadFile($request->file('image2'), 'products');
        }
        return $data;
    }
}
