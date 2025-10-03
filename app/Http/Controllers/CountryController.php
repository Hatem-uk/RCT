<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Google\Service\Dfareporting\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = \App\Models\Country::query()->paginate(20);
        return view('app.country.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.country.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $request->all();
            $country = \App\Models\Country::query()->create($data);
            return redirect()->route('country.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $country = \App\Models\Country::query()->findOrFail($id);
        return view('app.country.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $data = $request->all();
            $country = \App\Models\Country::query()->findOrFail($id);
            $country->update($data);
            return redirect()->route('country.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $country = \App\Models\Country::query()->findOrFail($id);
            if ($country->delete()) {
                return to_route('country.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return to_route('country.index')->with('alert', Helper::messageError());

        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
}
