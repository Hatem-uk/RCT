<?php

namespace App\Http\Controllers;

use Seshac\Otp\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\SmsSenderTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str; // Add this line

class OtpController extends Controller
{
    use SmsSenderTrait;

public function resendOtp(Request $request)
{
    try {
        // Validate the incoming request
        $validated = $request->validate(['phone' => 'required|string']);
        $identifier = '966' . preg_replace('/\s+/', '', $validated['phone']);

        // Check if the phone number exists in the users table
        $user = User::where('phone', $identifier)->first();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'رقم الهاتف غير موجود في قاعدة بيانات المستخدمين'
            ], 404);
        }

        // Set a fixed OTP for the specific number
        if ($identifier === '966559689171') {
            $otpToken = '123456';
        } else {
            // Generate a dynamic OTP for other numbers
            $otp = Otp::setValidity(10) // OTP validity in minutes
                ->setLength(6) // OTP length
                ->setMaximumOtpsAllowed(50) // Max number of regenerations
                ->setOnlyDigits(true) // Generate digits only
                ->setUseSameToken(false) // Re-generate a new OTP each time
                ->generate($identifier);

            $otpToken = $otp->token;
        }

        // Store the OTP in cache for validation
        Cache::put($identifier, $otpToken, now()->addMinutes(10));

        // SMS message
        $message = "لا تشارك رمز التفعيل لحماية البيانات والخصوصية: " . $otpToken . "\n تسجيل الدخول  RCT APP";
        $this->sendSms($message, $identifier);

        return response()->json([
            'status' => 'success',
            'message' => 'تم إرسال رمز التفعيل بنجاح',
            'otp' => $otpToken, // Optional: Remove in production for security
        ], 200);
    } catch (\Exception $e) {
        Log::error('Failed to send OTP', ['phone' => $identifier, 'error' => $e->getMessage()]);
        return response()->json(['status' => 'error', 'message' => 'فشل في إرسال رمز التفعيل'], 500);
    }
}


public function validateOtp(Request $request)
{
    $validated = $request->validate([
        'phone' => 'required|string',
        'otp' => 'required|string',
        'fcm_token' => 'nullable|string',  // Optional FCM token
    ]);

    $identifier = '966' . preg_replace('/\s+/', '', $validated['phone']);

    // Retrieve the stored OTP from cache
    $storedOtp = Cache::get($identifier);

    // Verify the OTP
    if ($storedOtp === null) {
        return response()->json(['status' => 'error', 'message' => 'الرمز غير صالح أو انتهت صلاحيته'], 400);
    }

    if ($storedOtp !== $validated['otp']) {
        return response()->json(['status' => 'error', 'message' => 'الرمز المدخل غير صحيح'], 400);
    }

    // Find the user based on phone number
    $user = User::where('phone', $identifier)->first();

    // Check if user exists
    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'المستخدم غير موجود'], 404);
    }

    // Log in the user
    Auth::login($user);

    // If FCM token is provided, update the user's FCM token
    if ($request->fcm_token) {
        $user->update(['fcm_token' => $request->fcm_token]);
    }

    // Create a token for the user
    $token = $user->createToken('auth-token-' . $user->id);

    return response()->json([
        'status' => 'success',
        'message' => 'تم تسجيل الدخول بنجاح',
                'token' => $token->plainTextToken,
        'user' => $user->only('id', 'name', 'phone', 'image', 'email'), // Exclude password
    ], 200);
}
 
// public function resendOtp(Request $request)
// {
//     $phone = '966' . preg_replace('/\s+/', '', $request->phone);
//     $testPhone = '966559689171'; // Test phone number
//     $testOtp = '123456'; // Static OTP for testing

//     // If the phone number matches the test phone, send the static OTP
//     if ($phone === $testPhone) {
//         return response()->json([
//             'status' => 'success',
//             'message' => 'تم إرسال رمز التفعيل بنجاح',
//             'otp' => $testOtp // Static OTP for testing
//         ], 200);
//     }

//     // Generate the dynamic OTP for other numbers
//     $otp = Otp::setValidity(10)
//         ->setLength(6)
//         ->setMaximumOtpsAllowed(5)
//         ->setOnlyDigits(true)
//         ->setUseSameToken(false)
//         ->generate($phone);

//     Cache::put($phone, $otp->token, now()->addMinutes(10));

//     $message = "لا تشارك رمز التفعيل لحماية البيانات والخصوصية: " . $otp->token . "\n تسجيل الدخول  RCT APP";
//     $this->sendSms($message, $phone);

//     return response()->json([
//         'status' => 'success',
//         'message' => 'تم إرسال رمز التفعيل بنجاح',
//         'otp' => $otp->token
//     ], 200);
// }

// public function validateOtp(Request $request)
// {
//     $phone = '966' . preg_replace('/\s+/', '', $request->phone);
//     $testPhone = '966559689171'; // Test phone number
//     $testOtp = '123456'; // Static OTP for testing

//     // Allow access if phone number and OTP match the test credentials
//     if ($phone === $testPhone && $request->otp === $testOtp) {
//         $user = User::firstOrCreate(['phone' => $phone]); // Create or find user for testing
//         Auth::login($user);

//         // Update FCM token if provided
//         if ($request->has('fcm_token')) {
//             $user->fcm_token = $request->fcm_token;
//             $user->save();
//         }

//         $token = $user->createToken('auth-token-' . $user->id);
//         return response()->json([
//             'status' => 'success',
//             'message' => 'تم تسجيل الدخول بنجاح',
//             'token' => $token->plainTextToken,
//             'user' => $user->only('id', 'name', 'phone', 'image', 'email')
//         ], 200);
//     }

//     // For other numbers, validate the dynamic OTP
//     $storedOtp = Cache::get($phone);
//     if ($storedOtp === $request->otp) {
//         $user = User::where('phone', $phone)->first();
//         if ($user) {
//             Auth::login($user);

//             // Update FCM token if provided
//             if ($request->has('fcm_token')) {
//                 $user->fcm_token = $request->fcm_token;
//                 $user->save();
//             }

//             $token = $user->createToken('auth-token-' . $user->id);
//             return response()->json([
//                 'status' => 'success',
//                 'message' => 'تم تسجيل الدخول بنجاح',
//                 'token' => $token->plainTextToken,
//                 'user' => $user->only('id', 'name', 'phone', 'image', 'email')
//             ], 200);
//         }
//     }

//     return response()->json(['status' => 'error', 'message' => 'الرمز المدخل غير صحيح أو منتهي الصلاحية'], 400);
// }


// public function validateOtp(Request $request)
// {
//     $validated = $request->validate([
//         'phone' => 'required|string',
//         'otp' => 'required|string',
//     ]);

//     $identifier = '966' . preg_replace('/\s+/', '', $validated['phone']);

//    // Log::info('OTP Validation Attempt', [
//         'identifier' => $identifier,
//         'provided_otp' => $validated['otp'],
//     ]);

//     // Retrieve the stored OTP from cache
//     $storedOtp = Cache::get($identifier);

//     // Log stored OTP for debugging
//    // Log::info('Stored OTP Retrieved', [
//         'identifier' => $identifier,
//         'stored_otp' => $storedOtp,
//     ]);

//     // Verify the OTP
//     if ($storedOtp === null) {
//         Log::warning('OTP Validation Failed - No OTP Found', [
//             'identifier' => $identifier,
//             'provided_otp' => $validated['otp'],
//         ]);
//         return response()->json(['status' => 'error', 'message' => 'Invalid OTP'], 400);
//     }

//     if ($storedOtp !== $validated['otp']) {
//         Log::warning('OTP Validation Failed', [
//             'identifier' => $identifier,
//             'provided_otp' => $validated['otp'],
//             'stored_otp' => $storedOtp,
//         ]);
//         return response()->json(['status' => 'error', 'message' => 'Invalid OTP'], 400);
//     }

//     // Log successful OTP validation
//    // Log::info('OTP Validation Successful', [
//         'identifier' => $identifier,
//     ]);

//     // Find the user based on phone number
//     $user = User::where('phone', $identifier)->first();

//     // Check if user exists
//     if (!$user) {
//         Log::warning('User not found', ['phone' => $identifier]);
//         return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
//     }

//     // Log in the user
//     Auth::login($user);

//     // Create a token for the user
//     $token = $user->createToken('auth-token-' . $user->id);

//     // Log token creation
//    // Log::info('Token generated for user', [
//         'user_id' => $user->id,
//     ]);

//     return response()->json([
//         'status' => 'success',
//         'message' => 'Login successful',
//         'user' => $user->only('id', 'name', 'phone','image'),
//     ], 200);
// }

// public function validateOtp(Request $request)
// {
//     $validated = $request->validate([
//         'phone' => 'required|string',
//         'otp' => 'required|string',
//         'fcm_token' => 'nullable|string',  // Optional FCM token
//     ]);

//     $identifier = '966' . preg_replace('/\s+/', '', $validated['phone']);

//    // Log::info('OTP Validation Attempt', [
//         'identifier' => $identifier,
//         'provided_otp' => $validated['otp'],
//     ]);

//     // Retrieve the stored OTP from cache
//     $storedOtp = Cache::get($identifier);

//     // Log stored OTP for debugging
//    // Log::info('Stored OTP Retrieved', [
//         'identifier' => $identifier,
//         'stored_otp' => $storedOtp,
//     ]);

//     // Verify the OTP
//     if ($storedOtp === null || $storedOtp !== $validated['otp']) {
//         Log::warning('OTP Validation Failed', [
//             'identifier' => $identifier,
//             'provided_otp' => $validated['otp'],
//             'stored_otp' => $storedOtp,
//         ]);
//         return response()->json(['status' => 'error', 'message' => 'Invalid OTP'], 400);
//     }

//     // Log successful OTP validation
//    // Log::info('OTP Validation Successful', [
//         'identifier' => $identifier,
//     ]);

//     // Find the user based on phone number
//     $user = User::where('phone', $identifier)->first();

//     // Check if user exists
//     if (!$user) {
//         Log::warning('User not found', ['phone' => $identifier]);
//         return response()->json(['status' => 'error', 'message' => 'User not found'], 404);
//     }

//     // Log in the user
//     Auth::login($user);

//     // If FCM token is provided, update the user's FCM token
//     if ($request->fcm_token) {
//         $user->update(['fcm_token' => $request->fcm_token]);

//         // Log FCM token update
//        // Log::info('FCM token updated for user', [
//             'user_id' => $user->id,
//             'fcm_token' => $request->fcm_token,
//         ]);
//     }

//     // Create a token for the user
//     $token = $user->createToken('auth-token-' . $user->id);

//     // Log token creation
//    // Log::info('Token generated for user', [
//         'user_id' => $user->id,
//     ]);

//     return response()->json([
//         'status' => 'success',
//         'message' => 'Login successful',
//         'user' => $user->only('id', 'name', 'phone', 'image', 'email', 'password'),
//     ], 200);
// }

    /**
     * Generate OTP for the given identifier.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateOtp(Request $request)
    {
        // The identifier can be a phone number, email, or any unique value
        $identifier = $request->input('phone_number'); // or email or other identifier

        // Generate the OTP
        $otp = Otp::generate($identifier);

        // Return the OTP and expiration time
        return response()->json([
            'otp' => $otp->token,
            'expires_at' => $otp->expires_at
        ]);
    }

    /**
     * Advanced OTP generation with custom settings.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateCustomOtp(Request $request)
    {
        $identifier = $request->input('phone_number');

        // Customize OTP settings and generate OTP
        $otp = Otp::setValidity(30)               // OTP validity in minutes
            ->setLength(6)                  // OTP length
            ->setMaximumOtpsAllowed(5)      // Max number of regenerations
            ->setOnlyDigits(true)           // Generate digits only
            ->setUseSameToken(false)        // Re-generate a new OTP each time
            ->generate($identifier);

        return response()->json([
            'otp' => $otp->token,
            'expires_at' => $otp->expires_at
        ]);
    }

    /**
     * Advanced OTP validation with limited attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function validateCustomOtp(Request $request)
    {
        $identifier = $request->input('phone_number');
        $otpToken = $request->input('otp');

        // Validate OTP with allowed attempts
        $verify = Otp::setAllowedAttempts(3)  // Allow 3 attempts to validate OTP
            ->validate($identifier, $otpToken);

        return response()->json($verify);
    }


public function sendOtpForPasswordReset(Request $request)
{
    // Validate phone number
    $request->validate([
        'phone' => 'required|string|exists:users,phone',
    ]);

    // Prepend country code if necessary
    $phone = '966' . $request->phone;

    // Generate OTP
    $otp = Otp::setValidity(5)
    ->setLength(6)
    ->setMaximumOtpsAllowed(50)
    ->setOnlyDigits(true)
    ->setUseSameToken(false)
    ->generate($phone);


    // Check if OTP has the token property
    if (isset($otp->token)) {
        // Send the OTP via SMS
        $smsSent = $this->sendSms("Your OTP for password reset is: " . $otp->token, $phone);

        // If SMS is sent successfully
        if ($smsSent) {
            return response()->json([
                'status' => 'success',
                'message' => 'OTP sent successfully!',
                'otp' => $otp->token, // For testing purposes, should be removed in production
            ], 200);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Failed to send OTP, try again later.',
            ], 500);
        }
    } else {
        // Handle case where OTP generation fails or token is not available
        return response()->json([
            'status' => 'failed',
            'message' => 'Failed to generate OTP.',
        ], 500);
    }
}

public function resetPassword(Request $request)
{
    // Validate the incoming request
    $validatedData = $request->validate([
        'phone' => 'required|string|exists:users,phone',
        'otp' => 'required|numeric',
        'new_password' => 'required|string|confirmed|min:8',
    ]);

    $phone = '966' . $request->phone; // Adjust based on your phone format
    $otpToken = $request->otp;


    // Validate OTP
    try {
        $verify = Otp::validate($phone, $otpToken);

        if ($verify->status === true) {
            // OTP validated, find the user
            $user = User::where('phone', $phone)->first();

            if ($user) {

                // Update the user's password
                $user->update([
                    'password' => Hash::make($request->new_password),
                ]);


                return response()->json([
                    'status' => 'success',
                    'message' => 'Password has been updated successfully!',
                ], 200);
            }


            return response()->json([
                'status' => 'failed',
                'message' => 'User not found!',
            ], 404);
        }

        // Log invalid OTP
        \Log::warning("Invalid OTP for phone: {$phone} with OTP: {$otpToken}");

        return response()->json([
            'status' => 'failed',
            'message' => 'Invalid OTP or OTP expired',
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'status' => 'error',
            'message' => 'An error occurred while resetting the password. Please try again later.',
        ], 500);
    }
}



}
