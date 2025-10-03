<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SubCategory;

class SubCategoryController extends Controller
{
    public function index() {
        $sub_categories = SubCategory::query()->whereStatus(1)->orderByDesc('created_at')->paginate(50);
        return view('seller.pages.sub_category.index', compact('sub_categories'));
    }
}
