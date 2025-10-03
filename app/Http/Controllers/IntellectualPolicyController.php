<?php

namespace App\Http\Controllers;

use App\Models\Intellectual_policy;
use Illuminate\Http\Request;
 use App\Helpers\Helper;
class IntellectualPolicyController extends Controller
{
  public function showFront()
    {
        $Intellectual_policys = Intellectual_policy::all(); // Paginate with 10 items per page
        return view('landing.Intellectual_policy', compact('Intellectual_policys'));
    }


    public function index()
    {
        $Intellectual_policy = Intellectual_policy::paginate(10);
        return view('Intellectual_policy.index', compact('Intellectual_policy'));
    }


    // Show the form for creating a new resource.
    public function create()
    {
        return view('Intellectual_policy.create');
    }

    public function store(Request $request)
    {
        try {
            // Translate and process the data
            $data = $this->checkData($request);
            $Intellectual_policy = Intellectual_policy::query()->create($data);

            // Return a success message
            return redirect()->route('Intellectual_policy.index')->with('alert', Helper::messageSuccess('created'));
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));

        }
    }

    // Show the form for editing the specified resource.
    public function edit(Intellectual_policy $Intellectual_policy)
    {
        return view('Intellectual_policy.edit', compact('Intellectual_policy'));
    }
public function show($id)
{
    $Intellectual_policy = Intellectual_policy::findOrFail($id);
    return view('Intellectual_policy.show', compact('Intellectual_policy'));
}


        public function update(Request $request, $id)
        {
        try {
            $Intellectual_policy = Intellectual_policy::findOrFail($id);

            $data = self::checkData($request);
            $Intellectual_policy->update($data);
            return to_route('Intellectual_policy.index')->with('success', 'تم التحديث بنجاح');
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }


    // Remove the specified resource from storage.
    public function destroy(Intellectual_policy $Intellectual_policy)
    {
        $Intellectual_policy->delete();
        return redirect()->route('Intellectual_policy.index')->with('success', 'Intellectual_policy section deleted successfully');
    }
    private function checkData($request): array
    {
        $data = $request->except( 'description_ar', 'description_en');

        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');

        return $data;
    }
}
