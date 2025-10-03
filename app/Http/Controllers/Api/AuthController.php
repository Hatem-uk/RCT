<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Traits\SmsSenderTrait;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Seshac\Otp\Otp;
 use App\Http\Resources\UserCollection;
use App\Http\Requests\UserStoreRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UserUpdateRequest;
 use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
 
class AuthController extends Controller


{
    use SmsSenderTrait;

   
//     public function login(Request $request)
//     {
//         $credentials = $request->validate([
//             'email' => 'required|email',
//             'password' => 'required',
//         ]);

//         if (!auth()->attempt($credentials)) {
//             throw ValidationException::withMessages([
//                 'email' => [trans('auth.failed')],
//             ]);
//         }

//         $user = User::whereEmail($request->email)->firstOrFail();

//         $token = $user->createToken('auth-token');
//         if ($request->fcm_token) $user->update(['fcm_token' => $request->fcm_token]);
//         return response()->json([
//             'token' => $token->plainTextToken,
//         ]);
//     }
//     public function register(Request $request)
// {
//     $validator = Validator::make($request->all(), [
//         'name' => 'required|string|max:255',
//         'email' => 'required|string|email|max:255|unique:users',
//         'phone' => 'required|string|unique:users,phone', // Ensure phone is unique
//         'password' => 'required|string|min:8|confirmed',
//         'image' => 'image|mimes:jpeg,png,jpg,gif,svg', // Image validation
//     ], [
//         'name.required' => 'الاسم مطلوب',
//         'email.unique' => 'البريد الإلكتروني مسجل بالفعل',
//         'phone.unique' => 'رقم الهاتف هذا مسجل بالفعل',
//         'password.confirmed' => 'كلمة المرور وتأكيدها غير متطابقتين',
//     ]);

//     if ($validator->fails()) {
//         return response()->json($validator->errors(), 422);
//     }

//     $validated = $validator->validated();

//     // Handle image upload
//     if ($request->hasFile('image') && $request->file('image')->isValid()) {
//         $uploadedFile = $request->file('image');
//         $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
//         $filePath = $uploadedFile->move(public_path('images/users'), $fileName);
//         $validated['image'] = 'images/users/' . $fileName;
//     }

//     // Append country code to the phone number
//     $identifier = '966' . preg_replace('/\s+/', '', $validated['phone']);

//     // Check if a user with the same phone number (formatted with country code) already exists
//     $existingUser = User::where('phone', $identifier)->first();
//     if ($existingUser) {
//         return response()->json([
//             'status' => 'error',
//             'message' => 'رقم الهاتف هذا مسجل بالفعل!',
//         ], 409); // HTTP 409 Conflict
//     }

//     // Create the user
//     $user = User::create([
//         'name' => $validated['name'],
//         'email' => $validated['email'],
//         'phone' => $identifier,
//         'password' => Hash::make($validated['password']),
//         'image' => $validated['image'] ?? null, // Null if no image provided
//     ]);

//     // Update FCM token if provided
//     if ($request->fcm_token) {
//         $user->update(['fcm_token' => $request->fcm_token]);
//     }

//     // Generate the auth token
//     $token = $user->createToken('auth-token');

//     return response()->json([
//         'token' => $token->plainTextToken,
//     ], 201);
// }
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        // No validation for 'fcm_token' so it remains optional
    ]);

    if (!auth()->attempt($credentials)) {
        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    $user = User::whereEmail($request->email)->firstOrFail();
    $token = $user->createToken('auth-token')->plainTextToken;

    // Update FCM token only if provided
    if ($request->filled('fcm_token')) {
        $user->update(['fcm_token' => $request->fcm_token]);
    }

    return response()->json([
        'token' => $token,
    ]);
}
public function register(Request $request)
{
    // Validate the incoming request
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255',
        'phone' => 'required|string',
        'password' => 'required|string|min:8|confirmed',
        'image' => 'image',
    ]);

    $validated = $validator->validated();

    // Normalize phone with country code
    $validated['phone'] = '966' . preg_replace('/\s+/', '', $validated['phone']);

    // Check if the email or phone number is already in use
    $errors = [];
    if (User::where('email', $validated['email'])->exists()) {
        $errors['email'] = 'البريد الإلكتروني مستخدم بالفعل.';
    }

    if (User::where('phone', $validated['phone'])->exists()) {
        $errors['phone'] = 'رقم الهاتف مستخدم بالفعل.';
    }

    if (!empty($errors)) {
        return response()->json(['errors' => $errors], 422);
    }

    // Handle image upload if provided
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $fileName = time() . '_' . $request->file('image')->getClientOriginalName();
        $validated['image'] = $request->file('image')->storeAs('images/users', $fileName, 'public');
    }

    // Create the user
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'password' => Hash::make($validated['password']),
        'image' => $validated['image'] ?? null,
    ]);

    // Update FCM token only if provided
    if ($request->filled('fcm_token')) {
        $user->update(['fcm_token' => $request->fcm_token]);
    }

    // Generate the auth token
    $token = $user->createToken('auth-token')->plainTextToken;

    return response()->json([
        'message' => 'تم التسجيل بنجاح',
        'token' => $token,
    ], 201);
}

public function deleteAccount(Request $request): JsonResponse
{
    // Get the authenticated user
    $user = auth()->user();

    if (!$user) {
        return response()->json([
            'status' => 'error',
            'message' => 'User not authenticated.',
        ], 401); // Unauthorized
    }

    // Delete user's associated image if exists
    if ($user->image) {
        Storage::disk('public')->delete($user->image);
    }

    // Delete the user account
    $user->tokens()->delete(); // Revoke all tokens
    $user->delete(); // Delete the user record

    return response()->json([
        'status' => 'success',
        'message' => 'Account deleted successfully.',
    ], 200); // OK
}



}
