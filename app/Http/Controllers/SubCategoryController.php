<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subCategories = SubCategory::query()->orderBy('created_at', 'desc')->paginate(50);
        return view('app.sub_category.index', compact('subCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::query()->active()->pluck('name', 'id');
        return view('app.sub_category.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        try {
            $data = self::checkData($request);
            $subCategory = SubCategory::query()->create($data);
            return to_route('sub_category.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SubCategory $subCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubCategory $subCategory)
    {
        $categories = Category::query()->active()->pluck('name', 'id');
        return view('app.sub_category.edit', compact('subCategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubCategory $subCategory)
    {
        try {
            $data = self::checkData($request);
            $subCategory->update($data);
            return to_route('sub_category.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubCategory $subCategory)
    {
        try {
            if ($subCategory->delete()) {
                return to_route('sub_category.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return to_route('sub_category.index')->with('alert', Helper::messageError());

        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData($request): array
    {
        $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
        $data['status'] = $request->input('status');
        if ($request->hasFile('image')) {
            $data['image'] = Helper::uploadFile($request->file('image'), 'categories');
        }
        $data['category_id'] = $request->input('category_id');
        return $data;
    }
}
