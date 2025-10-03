<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\View\View;
use App\Models\Preferable;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\PreferableStoreRequest;
use App\Http\Requests\PreferableUpdateRequest;
use App\Helpers\Helper;

class PreferableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Preferable::class);

        $search = $request->get('search', '');

        $preferables = Preferable::search($search)
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('Preferable.index', compact('preferables', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create(Request $request): View
    {
        //$this->authorize('create', Preferable::class);
  $users = User::all();

        return view('Preferable.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    try {

        $data = $this->checkData($request); // Updated `checkData` method call
          $Preferable = Preferable::create($data); // Use `create` method directly

        return to_route('preferables.index')->with('alert', Helper::messageSuccess('created'));
    } catch (\Exception $ex) {
        \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}

public function update(Request $request, $id)
{
try {
    $Preferable = Preferable::findOrFail($id);

    $data = self::checkData($request);
    $Preferable->update($data);
    return to_route('preferables.index')->with('success', 'تم التحديث بنجاح');
} catch (\Exception $ex) {
    return back()->with('alert', Helper::messageErrorException($ex));
}
}

private function checkData($request): array
{
    $data = [
        'description' => Helper::translateData($request, 'description_ar', 'description_en'),
        'orderNumber' => $request->input('orderNumber'),
        'user_id' => $request->input('user_id'),
    ];

    if ($request->hasFile('file')) {
        $data['file'] = Helper::uploadFile($request->file('file'), 'images');
    }

    return $data;
}

     /**
     * Display the specified resource.
     */
    public function show(Request $request, Preferable $preferable): View
    {
        //$this->authorize('view', $preferable);

        return view('Preferable.show', compact('preferable'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Preferable $preferable): View
    {
        //$this->authorize('update', $preferable);
        $users = User::all();

        return view('Preferable.edit', compact('preferable','users'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Preferable $preferable
    ): RedirectResponse {
        //$this->authorize('delete', $preferable);
   if ($preferable->file) {
            $imagePath = public_path($preferable->file);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $preferable->delete();
        return redirect()
            ->route('preferables.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
