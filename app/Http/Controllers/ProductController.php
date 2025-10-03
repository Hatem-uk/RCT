<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\City;
use App\Models\Country;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::query()->paginate(50);
        return view('app.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sellers = Seller::query()->pluck('name', 'id');
        $cities = City::query()->get();
        return view('app.products.create', compact('sellers', 'cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = self::checkData($request);
            $products = Product::query()->create($data);
            return redirect()->route('products.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $sellers = Seller::query()->pluck('name', 'id');
        $cities = City::query()->get();
        return view('app.products.edit', compact('product', 'sellers', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $data = self::checkData($request);
            $product->update($data);
            return redirect()->route('products.index')->with('alert', Helper::messageSuccess('updated'));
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
                return redirect()->route('products.index')->with('alert', Helper::messageSuccess('deleted'));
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
