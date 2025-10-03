<?php

namespace App\Http\Controllers;

use App\Models\Terms;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\TermsStoreRequest;
use App\Http\Requests\TermsUpdateRequest;
use App\Helpers\Helper;

class TermsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

       public function showFront()
    {
        $allTerms = Terms::all();
        return view('landing.all-terms', compact('allTerms'));
    }


    public function index(Request $request): View
    {
        //$this->authorize('view-any', Terms::class);


        $allTerms = Terms::paginate(10);

        return view('app.all_terms.index', compact('allTerms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Terms::class);

        return view('app.all_terms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Terms = Terms::create($data); // Use `create` method directly

            return to_route('all-terms.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    public function update(Request $request, $id)
    {
    try {
        $allTerms = Terms::findOrFail($id);

        $data = self::checkData($request);
        $allTerms->update($data);
        return to_route('all-terms.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}

    private function checkData($request): array
    {
        return [
            'terms' => Helper::translateData($request, 'terms_ar', 'terms_en') ?? null,


        ];
    }




    /**
     * Display the specified resource.
     */
    public function show(Request $request, Terms $terms): View
    {
        //$this->authorize('view', $terms);

        return view('app.all_terms.show', compact('terms'));
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(Terms $terms): View
{
    return view('app.all_terms.edit', compact('terms'));
}

    /**
     * Update the specified resource in storage.
     */



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Terms $terms): RedirectResponse
    {
        //$this->authorize('delete', $terms);

        $terms->delete();

        return redirect()
            ->route('all-terms.index')
            ->withSuccess(__('crud.common.removed'));
    }


}
