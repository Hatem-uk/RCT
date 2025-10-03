<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Intellectual_policy;
use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
class IntellectualPolicyController extends Controller
{
 
        use ResponseTrait;

    // Return a list of all records
  public function index()
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Fetch all records of Intellectual_policy
        $Intellectual_policyItems = Intellectual_policy::orderByDesc('created_at')->get();

        // Transform the data
        $data = $Intellectual_policyItems->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                 'created_at' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        // Return success response
        return response()->json(['data' => $data], 200);
    } catch (\Exception $ex) {
        \Log::error('Error fetching WhoWeAre items:', ['error' => $ex->getMessage()]);
        return response()->json(['error' => 'فشل في استرجاع البيانات'], 500);
    }
}

   public function show($id)
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Find the record by ID
        $Intellectual_policy = Intellectual_policy::findOrFail($id);

        // Transform the data
        $data = [
            'id' => $Intellectual_policy->id,
            'description' => $Intellectual_policy->getTranslation('description', $locale, false) ?? $Intellectual_policy->getTranslation('description', 'en'),
             'created_at' => $Intellectual_policy->created_at->format('Y-m-d H:i:s'),
        ];

        // Return success response
        return response()->json(['data' => $data], 200);
    } catch (\Exception $ex) {
        \Log::error('Error fetching Intellectual_policy item:', ['error' => $ex->getMessage()]);
        return response()->json(['error' => 'فشل في استرجاع البيانات'], 500);
    }
}


    

   
 
}
