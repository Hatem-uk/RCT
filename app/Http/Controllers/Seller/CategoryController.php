<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::query()->whereStatus(1)->orderByDesc('created_at')->paginate(50);
        return view('seller.pages.category.index', compact('categories'));
    }
}
