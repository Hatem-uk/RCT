<?php
namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\OperUserDetail;
use App\Models\User;
use Illuminate\Http\Request;
 use App\Mail\UserOperDetail;
 use Illuminate\Support\Facades\Mail;

class OperUserDetailsController extends Controller
{
    /**
     * Store a new OperUserDetail.
     */
public function displayUsersOper($user_id, $opportunity_id)
{
        $operUserDetails = OperUserDetail::where('user_id', $user_id)
        ->where('opportunity_id', $opportunity_id)
        ->get();
     

    // Check if the details are empty and return an error message
    if ($operUserDetails->isEmpty()) {
        return view('opportunities.oper_user_details', [
'error' => 'لم يتم العثور على التفاصيل للمستخدم والفرصة المحددة.',
        ]);
    }

    // Format the data for the view
    $details = $operUserDetails->map(function ($detail) {
        return [
            'user_name' => $detail->user_name ?? 'غير متوفر',
            'card_number' => $detail->card_number ?? 'غير متوفر',
            'card_date' => $detail->card_date ?? 'غير متوفر',
            'phone' => $detail->phone ?? 'غير متوفر',
            'image' => $detail->image ? asset($detail->image) : 'غير متوفر',
            'created_at' => $detail->created_at->format('Y-m-d H:i:s') ?? 'غير متوفر',
        ];
    });

    // Return the data to the view
    return view('opportunities.oper_user_details', [
'message' => 'تم استرجاع التفاصيل بنجاح.',
        'data' => $details,
    ]);
}

// if need to display data for mobile later
// public function displayUsersOper($user_id, $opportunity_id)
// {
//     // Retrieve the user's operation details for the given opportunity
//     $operUserDetails = OperUserDetail::where('user_id', $user_id)
//         ->where('opportunity_id', $opportunity_id)
//         ->get();

//     if ($operUserDetails->isEmpty()) {
//         return response()->json([
//             'error' => 'No details found for the specified user and opportunity.',
//         ], 404);
//     }

//     // Format the data for the response
//     $details = $operUserDetails->map(function ($detail) {
//         return [
//             'user_name' => $detail->user_name ?? 'غير متوفر',
//             'card_number' => $detail->card_number ?? 'غير متوفر',
//             'card_date' => $detail->card_date ?? 'غير متوفر',
//             'phone' => $detail->phone ?? 'غير متوفر',
//             'image' => $detail->image ? asset($detail->image) : 'غير متوفر',
//             'created_at' => $detail->created_at->format('Y-m-d H:i:s') ?? 'غير متوفر',
//         ];
//     });

//     return response()->json([
//         'message' => 'Details retrieved successfully.',
//         'data' => $details,
//     ], 200);
// } 

  public function store(Request $request)
{
    $user = Auth::user(); // Get the authenticated user

    $validated = $request->validate([
        'user_name' => 'required|string|max:255',
        'opportunity_id' => 'required|string',
        
        'card_number' => 'nullable|string|max:255',
        'card_date' => ' nullable|string',
        'phone' => 'required',
        'image' => 'nullable|image|max:2048',
    ]);

    // Attach the authenticated user's ID to the validated data
    $validated['user_id'] = $user->id;

    // Handle image upload
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $uploadedFile = $request->file('image');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/client'), $fileName);
        $validated['image'] = 'images/client/' . $fileName;
    }

    // Create a new record with the data
    $operUserDetail = OperUserDetail::create($validated);

    // Optional: Send an email notification
 
    return response()->json([
        'message' => 'تم شراء الاسهم بنجاح.',
        'data' => $operUserDetail,
    ], 201);
}



    /**
     * Fetch all OperUserDetails.
     */
    public function index()
    {
        $operUserDetails = OperUserDetail::all();

        return response()->json([
            'message' => 'تم جلب تفاصيل المستخدمين بنجاح.',
            'data' => $operUserDetails,
        ], 200);
    }

    /**
     * Show a specific OperUserDetail.
     */
    public function show($id)
    {
        $operUserDetail = OperUserDetail::find($id);

        if (!$operUserDetail) {
            return response()->json([
                'message' => 'تفاصيل المستخدم غير موجودة.',
            ], 404);
        }

        return response()->json([
            'message' => 'تم جلب تفاصيل المستخدم بنجاح.',
            'data' => $operUserDetail,
        ], 200);
    }


    public function update(Request $request, $id)
{
    $operUserDetail = OperUserDetail::find($id);

    if (!$operUserDetail) {
        return response()->json([
                'message' => 'تفاصيل المستخدم غير موجودة.',
        ], 404);
    }

    $validated = $request->validate([
        'user_id' => 'nullable|exists:users,id',
        'user_name' => 'string|max:255',
        'card_number' => 'string|max:255',
        'card_date' => 'string|max:255',
        'phone' => 'string|max:15',
        'image' => 'nullable|image|max:2048',
    ]);

    // Handle image upload
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        // Delete old image if it exists
        if ($operUserDetail->image && file_exists(public_path($operUserDetail->image))) {
            unlink(public_path($operUserDetail->image));
        }

        $uploadedFile = $request->file('image');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $filePath = $uploadedFile->move(public_path('images/client'), $fileName);
        $validated['image'] = 'images/client/' . $fileName;
    }

    $operUserDetail->update($validated);

    return response()->json([
            'message' => 'تم تحديث تفاصيل المستخدم بنجاح.',
        'data' => $operUserDetail,
    ], 200);
}
private function sendEmailNotification($operUserDetail)
{
    $toEmail = "apprct.notification@gmail.com";
    $user = Auth::user(); // Get the currently authenticated user

    Mail::to($toEmail)->send(new UserOperDetail(
        "تم شراء فرص  جديد",
        $user->name,
        $user->email,
        $operUserDetail->user_name,   // User name from the record
        $operUserDetail->card_number, // Card number
        $operUserDetail->card_date,   // Card date
        $operUserDetail->phone,       // Phone number
        $operUserDetail->image        // Image path
    ));
}
    /**
     * Update a specific OperUserDetail.
     */
       /**
     * Delete a specific OperUserDetail.
     */
    public function destroy($id)
    {
        $operUserDetail = OperUserDetail::find($id);

        if (!$operUserDetail) {
            return response()->json([
                'message' => 'تفاصيل المستخدم غير موجودة.',
            ], 404);
        }

        $operUserDetail->delete();

        return response()->json([
            'message' => 'تم حذف تفاصيل المستخدم بنجاح.',
        ], 200);
    }
}
