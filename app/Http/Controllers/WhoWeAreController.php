<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhoWeAre;
use App\Helpers\Helper;

class WhoWeAreController extends Controller
{


  public function showFront()
    {
        $whoWeAres = WhoWeAre::all(); // Paginate with 10 items per page
        return view('landing.who-we-are', compact('whoWeAres'));
    }


    public function index()
    {
        $whoWeAre = WhoWeAre::paginate(10);
        return view('whoWeAre.index', compact('whoWeAre'));
    }


    // Show the form for creating a new resource.
    public function create()
    {
        return view('whoWeAre.create');
    }

    public function store(Request $request)
    {
        try {
            // Translate and process the data
            $data = $this->checkData($request);
            $WhoWeAre = WhoWeAre::query()->create($data);

            // Return a success message
            return redirect()->route('who-we-are.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));

        }
    }

    // Show the form for editing the specified resource.
    public function edit(WhoWeAre $whoWeAre)
    {
        return view('whoWeAre.edit', compact('whoWeAre'));
    }
public function show($id)
{
    $whoWeAre = WhoWeAre::findOrFail($id);
    return view('whoWeAre.show', compact('whoWeAre'));
}


        public function update(Request $request, $id)
        {
        try {
            $whoWeAre = WhoWeAre::findOrFail($id);

            $data = self::checkData($request);
            $whoWeAre->update($data);
            return to_route('who-we-are.index')->with('success', 'تم التحديث بنجاح');
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }


    // Remove the specified resource from storage.
    public function destroy(WhoWeAre $whoWeAre)
    {
        $whoWeAre->delete();
        return redirect()->route('who-we-are.index')->with('success', 'Who We Are section deleted successfully');
    }
    private function checkData($request): array
    {
        $data = $request->except( 'description_ar', 'description_en');

        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');

        return $data;
    }
}
