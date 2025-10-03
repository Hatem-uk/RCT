<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use Illuminate\Support\Facades\App;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::paginate(25);
        return view('servics.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = $this->checkData($request);
            Service::create($data);

             return redirect()->route('services.index')->with('alert', __('service_created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData($request)
    {
        $data = $request->except('name_ar', 'name_en', 'description_ar', 'description_en', 'price');
        $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
        $data['price'] = $request->price;
        return $data;
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return view('servics.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('servics.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        try {
            $data = $this->checkData($request);
            $service->update($data);

             return redirect()->route('services.index')->with('alert',__('service_updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        try {
            $service->delete();

             return redirect()->route('services.index')->with('alert', __('service_deleted'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }
}
