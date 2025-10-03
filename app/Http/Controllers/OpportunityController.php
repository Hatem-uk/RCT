<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use App\Models\PaymentTransaction; // Ensure correct model import
use App\Helpers\Helper;

class OpportunityController extends Controller
{


public function show($id)
{
    // Find the opportunity by ID
    $opportunity = Opportunity::find($id);

    if (!$opportunity) {
        return redirect()->route('opportunities.index')->with('error', 'Opportunity not found.');
    }

    // Retrieve users who have successful payments for this opportunity
    $users = PaymentTransaction::where('opportunity_id', $id)
        ->with('user') // Eager load the user related to the payment transaction
        ->get();

    // If no users have paid, handle this scenario
    if ($users->isEmpty()) {
        $users = collect(); // Empty collection to avoid null issues in the Blade template
    }

    // Prepare the data to send to the view
    $userDetails = $users->map(function($payment) {
        $user = $payment->user; // Reference the user directly
        return [
            'user_name' => $user->name ?? 'غير متوفر',
            'user_id' => $user->id ?? 'غير متوفر',
            'user_email' => $user->email ?? 'غير متوفر',
            'user_phone' => $user->phone ?? 'غير متوفر',
            'opportunity_count' => $payment->opportunity_Count ?? 'غير متوفر',
            'amount' => $payment->amount ?? 'غير متوفر',
            'payment_date' => $payment->created_at ? $payment->created_at->format('Y-m-d') : 'غير متوفر',
        ];
    });

    return view('opportunities.show', compact('opportunity', 'userDetails'));
}


    public function index()
    {

        $opportunities = Opportunity::paginate(20);
        return view('opportunities.index', compact('opportunities'));

    }
    public function showPartialPaymentForm(Opportunity $opportunity)
    {
        return view('opportunities.partial-payment', compact('opportunity'));
    }

    public function create()
    {
        return view('opportunities.create');
    }

    public function store(Request $request)
{
    try {

        $data = $this->checkData($request); // Updated `checkData` method call
          $opportunity = Opportunity::create($data); // Use `create` method directly

        return to_route('opportunities.index')->with('success', '👍.');
    } catch (\Exception $ex) {
        \Log::error('Error storing opportunity:', ['error' => $ex->getMessage()]);
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}





public function showOpportunityWithUsers($id)
{
    // Find the opportunity by ID
    $opportunity = Opportunity::find($id);

    if (!$opportunity) {
        return redirect()->route('opportunities.index')->with('error', 'Opportunity not found.');
    }

    // Retrieve users who have successful payments for this opportunity
    $users = PaymentTransaction::where('opportunity_id', $id)
        ->whereJsonContains('payment_info->result', 'SUCCESS') // Adjust based on your database structure
        ->with('user') // Load associated users
        ->get();

    return view('opportunities.show', compact('opportunity', 'users'));
}


    public function edit(Opportunity $opportunity)
    {
        return view('opportunities.edit', compact('opportunity'));
    }

    public function update(Request $request, $id)
    {
        try {
            // البحث عن الفرصة باستخدام ID أو إرجاع خطأ إذا لم يتم العثور عليها
            $opportunity = Opportunity::findOrFail($id);

            // التحقق من البيانات المدخلة باستخدام دالة checkData
            $data = $this->checkData($request);  // استخدم $this بدلاً من $self

            // تحديث البيانات في السجل الحالي
            $opportunity->update($data);

            // إعادة التوجيه إلى صفحة الفرص مع رسالة نجاح
            return redirect()->route('opportunities.index')->with('success', '👍');

        } catch (\Exception $ex) {
            // تسجيل الخطأ في السجلات
            \Log::error('Error updating opportunity:', ['error' => $ex->getMessage()]);

            // إعادة التوجيه إلى الصفحة السابقة مع عرض رسالة الخطأ
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }


 public function destroy($id)
{
    $opportunity = Opportunity::findOrFail($id);
    $opportunity->delete();

    return redirect()->route('opportunities.index')
        ->with('success', 'تم حذف الفرصة بنجاح.');
}

private function checkData($request): array
{
    $data = [
        'name' => Helper::translateData($request, 'name_ar', 'name_en'),
        'description' => Helper::translateData($request, 'description_ar', 'description_en'),
        'location' => Helper::translateData($request, 'location_ar', 'location_en'),
        'total_price' => $request->input('total_price'),
        'opportunity_price' => $request->input('opportunity_price'),
        'percent_number' => $request->input('percent_number'),
        'opportunity_count' => $request->input('opportunity_count'),
        'number_time' => $request->input('number_time'),//the number of time that the user will pay the opportunity
        'number_opportunity_pay' => null, // Fixed static value
        'user_id' => auth()->id(), // Associate the opportunity with the current user
    ];

    foreach (['image1', 'image2', 'image3', 'image4'] as $image) {
        if ($request->hasFile($image)) {
            $data[$image] = Helper::uploadFile($request->file($image), 'images');
        }
    }

    return $data;
}



}
