<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Resources\UserResource;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;
use App\Http\Requests\UserStoreRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{


    public function getUser(Request $request)
{
    $user = Auth::user();

    // Return the authenticated user's name, phone, email, and password
    return response()->json([
        'name' => $user->name,
        'phone' => $user->phone,
        'email' => $user->email,
        'password' => $user->password, // Note: Avoid returning raw password in production
    ], 200);
}

    //  public function getUser(Request $request)
    // {
    //             $user = Auth::user();

    //     // Return the authenticated user's data
    //     return response()->json($request->user());
    // }
    public function index(Request $request): UserCollection
    {
        //$this->authorize('view-any', User::class);

        $search = $request->get('search', '');

        $users = User::search($search)
            ->latest()
            ->paginate();

        return new UserCollection($users);
    }

    public function store(UserStoreRequest $request): UserResource
    {
        //$this->authorize('create', User::class);

        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);

         if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/users'), $fileName);
            $validated['image'] = 'images/users/' . $fileName;
        }

        $user = User::create($validated);

        $user->syncRoles($request->roles);

        return new UserResource($user);
    }

    public function show(Request $request, User $user): UserResource
    {
        //$this->authorize('view', $user);

        return new UserResource($user);
    }

     public function updateFcmToken(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fcm_token' => 'required|string',
        ]);

        $user->fcm_token = $request->input('fcm_token');
        $user->save();

        return response()->json(['message' => 'FCM token updated successfully']);
    }

    // public function update(UserUpdateRequest $request, User $user): UserResource
    // {
    //     //$this->authorize('update', $user);

    //     $validated = $request->validated();

    //     if (empty($validated['password'])) {
    //         unset($validated['password']);
    //     } else {
    //         $validated['password'] = Hash::make($validated['password']);
    //     }

    //      if ($request->hasFile('image') && $request->file('image')->isValid()) {
    //         // Delete the old image
    //         if ($user->image) {
    //             $oldImagePath = public_path($user->image);
    //             if (file_exists($oldImagePath)) {
    //                 unlink($oldImagePath);
    //             }
    //         }

    //         // Store the new image in 'public/images/users'
    //         $uploadedFile = $request->file('image');
    //         $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
    //         $filePath = $uploadedFile->move(public_path('images/users'), $fileName);
    //         $validated['image'] = 'images/users/' . $fileName;
    //     }



    //     $user->update($validated);

    //     $user->syncRoles($request->roles);

    //     return new UserResource($user);
    // }
public function update(Request $request)
{
    // Get the currently authenticated user
    $user = auth()->user(); // or Auth::user()

    if (!$user) {
        return response()->json([
            'message' => __('User not found'),
            'status' => 404,
        ], 404);
    }

    // Log to verify if user is authenticated
    Log::info('Authenticated user:', ['user_id' => $user->id]);

    // Validate form input
    $validated = $this->validateUserForm($request, $user);

    // Handle image upload (refactored to a separate method)
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $validated['image'] = $this->handleImageUpload($request->file('image'), $user->image);
    }

    // Hash the password (if provided)
    if (!empty($validated['password'])) {
        $validated['password'] = bcrypt($validated['password']);
    } else {
        unset($validated['password']); // Avoid overwriting with null
    }

    // Update the user
    $user->update($validated);
    Log::info('User updated successfully:', ['user_id' => $user->id, 'updated_data' => $validated]);

    return response()->json([
        'message' => __('crud.common.updated'),
        'user' => $user,
    ]);
}

/**
 * Validate user form input.
 */
protected function validateUserForm(Request $request, User $user)
{
    return $request->validate([
        'name' => ['nullable', 'max:255', 'string'], // Optional field
        'email' => ['nullable', 'email', Rule::unique('users')->ignore($user->id)], // Optional field
        'phone' => ['nullable', 'string'], // Optional field
        'password' => ['nullable', 'string', 'min:8'], // Optional field
        'image' => ['nullable', 'image'], // Optional field
    ]);
}

/**
 * Handle image upload and deletion of the old image.
 */
protected function handleImageUpload($uploadedFile, $oldImagePath = null)
{
    $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
    $uploadedFile->move(public_path('images/users'), $fileName);

    // Delete old image if it exists
    if ($oldImagePath) {
        $fullOldImagePath = public_path($oldImagePath);
        if (file_exists($fullOldImagePath)) {
            unlink($fullOldImagePath);
            Log::info('Deleted old image:', ['old_image_path' => $fullOldImagePath]);
        }
    }

    return 'images/users/' . $fileName;
}



    public function destroy(Request $request, User $user): Response
    {
        //$this->authorize('delete', $user);

         if ($user->image) {
            $imagePath = public_path($user->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $user->delete();

        return response()->noContent();
    }
}
