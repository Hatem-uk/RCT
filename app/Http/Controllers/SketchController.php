<?php

   namespace App\Http\Controllers;

use App\Models\Sketch;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\SketchStoreRequest;
use App\Http\Requests\SketchUpdateRequest;
use Illuminate\Support\Facades\Log;
use App\Helpers\Helper;

class SketchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index(Request $request): View
{
    //$this->authorize('view-any', Sketch::class);

    $search = $request->get('search', '');
    $sortOrder = $request->get('sort_order', 'asc'); // Default to ascending

    // Validate sort order
    $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'asc';

    $sketches = Sketch::search($search)
        ->orderBy('id', $sortOrder) // Apply sorting by 'id'
        ->paginate(25)
        ->withQueryString();

    return view('app.sketches.index', compact('sketches', 'search', 'sortOrder'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Sketch::class);

        return view('app.sketches.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Sketch = Sketch::create($data); // Use `create` method directly

            return to_route('sketches.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Sketch:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    public function update(Request $request, $id)
    {
    try {
        $Sketch = Sketch::findOrFail($id);

        $data = self::checkData($request);
        $Sketch->update($data);
        return to_route('sketches.index')->with('success', 'تم التحديث بنجاح');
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
    public function show(Request $request, Sketch $sketch): View
    {
        //$this->authorize('view', $sketch);

        return view('app.sketches.show', compact('sketch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Sketch $sketch): View
    {
        //$this->authorize('update', $sketch);

        return view('app.sketches.edit', compact('sketch'));
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Sketch $sketch): RedirectResponse
    {
        //$this->authorize('delete', $sketch);

        if ($sketch->image) {
            $imagePath = public_path($sketch->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $sketch->delete();

        return redirect()
            ->route('sketches.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
