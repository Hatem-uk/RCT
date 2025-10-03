<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::query()->orderBy('created_at', 'desc')->paginate(50);
        return view('app.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        try {
            $data = self::checkData($request);
            $category = Category::query()->create($data);
            return to_route('category.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('app.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        try {
            $data = self::checkData($request);
            $category->update($data);
            return to_route('category.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            if ($category->delete()) {
                return to_route('category.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return to_route('category.index')->with('alert', Helper::messageError());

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
        return $data;
    }
}
