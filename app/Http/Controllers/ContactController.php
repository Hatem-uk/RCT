<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\ContactEmail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Send email using the new ContactEmail system
            Mail::to('xavio1115@gmail.com')
                ->send(new ContactEmail(
                    $request->name,
                    $request->email,
                    $request->subject,
                    $request->message
                ));

            return redirect()->back()->with('success', 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.');

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'حدث خطأ في إرسال الرسالة. يرجى المحاولة مرة أخرى.')
                ->withInput();
        }
    }
}