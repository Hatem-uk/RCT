<?php

namespace App\Http\Controllers;

use App\Models\Condition;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\ConditionStoreRequest;
use App\Http\Requests\ConditionUpdateRequest;
use App\Helpers\Helper;

class ConditionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function showFront()
    {
        $conditions = Condition::all();
        return view('landing.conditions', compact('conditions'));
    }


    public function index(Request $request): View
    {
        //$this->authorize('view-any', Condition::class);

        $search = $request->get('search', '');

        $conditions = Condition::paginate(5);

        return view('app.conditions.index', compact('conditions', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Condition::class);

        return view('app.conditions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $data = $this->checkData($request); // Updated `checkData` method call
              $Condition = Condition::create($data); // Use `create` method directly

            return to_route('conditions.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            \Log::error('Error storing Preferable:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

     /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, $id)
    {
    try {
        $Condition = Condition::findOrFail($id);

        $data = self::checkData($request);
        $Condition->update($data);
        return to_route('conditions.index')->with('success', 'تم التحديث بنجاح');
    } catch (\Exception $ex) {
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}

    private function checkData($request): array
    {
        return [
            'condition' => Helper::translateData($request, 'condition_ar', 'condition_en') ?? null,


        ];
    }


    /**
     * Display the specified resource.
     */
    public function show(Request $request, Condition $condition): View
    {
        //$this->authorize('view', $condition);

        return view('app.conditions.show', compact('condition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Condition $condition): View
    {
        //$this->authorize('update', $condition);

        return view('app.conditions.edit', compact('condition'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(
        Request $request,
        Condition $condition
    ): RedirectResponse {
        //$this->authorize('delete', $condition);

        $condition->delete();

        return redirect()
            ->route('conditions.index')
            ->withSuccess(__('crud.common.removed'));
    }

}
