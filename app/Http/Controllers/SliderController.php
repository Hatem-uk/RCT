<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sliders = Slider::query()->paginate(50);
        return view('app.sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('app.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $data = self::checkData($request);
            $sliders = Slider::query()->create($data);
            return to_route('sliders.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Slider $slider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('app.sliders.edit', compact('slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        try {
            $data = self::checkData($request);
            $slider->update($data);
            return to_route('sliders.index')->with('alert', Helper::messageSuccess('updated'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Slider $slider)
    {
        try {
            if ($slider->delete()) {
                return to_route('sliders.index')->with('alert', Helper::messageSuccess('deleted'));
            }
            return to_route('sliders.index')->with('alert', Helper::messageError());

        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData($request): array
    {
        $data['title'] = Helper::translateData($request, 'title_ar', 'title_en');
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
        if ($request->hasFile('image')) {
            $data['image'] = Helper::uploadFile($request->file('image'), 'sliders');
        }
        return $data;
    }
}
