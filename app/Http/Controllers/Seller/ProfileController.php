<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return view('seller.pages.profile.index');
    }
    public function edit()
    {
        $categories = Category::query()->active()->pluck('name', 'id');
        $cities = City::query()->get();
        $seller = auth()->user();
        return view('seller.pages.profile.edit', compact('categories', 'cities', 'seller'));
    }
    public function update(Request $request)
    {
        $seller = auth()->user();
        $seller->update($request->all());

        return redirect()->route('seller.profile.index')->with('success', 'Profile updated successfully.');
    }
}
