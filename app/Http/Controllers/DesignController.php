<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\DesignStoreRequest;
use App\Http\Requests\DesignUpdateRequest;
use Illuminate\Support\Facades\Log;
use App\Helpers\Helper;

class DesignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request): View
{
    //$this->authorize('view-any', Design::class);

    $search = $request->get('search', '');
    $sortOrder = $request->get('sort_order', 'asc'); // Default to ascending

    // Validate sort order
    $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'asc';

    $designs = Design::search($search)
        ->orderBy('id', $sortOrder) // Apply sorting by 'id'
        ->paginate(25)
        ->withQueryString();

    return view('app.designs.index', compact('designs', 'search', 'sortOrder'));
}


  /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Design::class);

        return view('app.designs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    try {

        $data = $this->checkData($request); // Updated `checkData` method call
          $Design = Design::create($data); // Use `create` method directly

        return to_route('designs.index')->with('alert', Helper::messageSuccess('created'));
    } catch (\Exception $ex) {
        \Log::error('Error storing Design:', ['error' => $ex->getMessage()]);
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Design $design): View
    {
        //$this->authorize('update', $design);

        return view('app.designs.edit', compact('design'));
    }

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, $id)
    {
    try {
        $Design = Design::findOrFail($id);

        $data = self::checkData($request);
        $Design->update($data);
        return to_route('designs.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
    }

private function checkData($request): array
{
    $data = [
        'name' => Helper::translateData($request, 'name_ar', 'name_en') ,
        'description' => Helper::translateData($request, 'description_ar', 'description_en') ,
        'price' => $request->input('price'),
    ];

    if ($request->hasFile('image1')) {
        $data['image1'] = Helper::uploadFile($request->file('image1'), 'images');
    }
    if ($request->hasFile('image2')) {
        $data['image2'] = Helper::uploadFile($request->file('image2'), 'images');
    }
    if ($request->hasFile('image3')) {
        $data['image3'] = Helper::uploadFile($request->file('image3'), 'images');
    }
    if ($request->hasFile('image')) {
        $data['image'] = Helper::uploadFile($request->file('image'), 'images');
    }

    return $data;
}



    /**
     * Display the specified resource.
     */
    public function show(Request $request, Design $design): View
    {
        //$this->authorize('view', $design);

        return view('app.designs.show', compact('design'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Design $design): RedirectResponse
    {
        //$this->authorize('delete', $design);

       if ($design->image) {
            $imagePath = public_path($design->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $design->delete();

        return redirect()
            ->route('designs.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
