<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\UserStoreRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', User::class);

        $search = $request->get('search', '');

        $users = User::search($search)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('app.users.index', compact('users', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', User::class);

        $roles = Role::get();

        return view('app.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request): RedirectResponse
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

        return redirect()
            ->route('users.edit', $user)
            ->withSuccess(__('crud.common.created'));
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


    /**
     * Display the specified resource.
     */
    public function show(Request $request, User $user): View
    {
        //$this->authorize('view', $user);

        return view('app.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, User $user): View
    {
        //$this->authorize('update', $user);

        $roles = Role::get();

        return view('app.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, User $user)
{
    // Log the incoming request data
    Log::info('Incoming request data:', ['request_data' => $request->all()]);

    // Validate the incoming request data
    $validated = $request->validate([
        'name' => ['required', 'max:255', 'string'],
        'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
         'password' => ['nullable', 'string', 'min:8'],
        'image' => ['nullable', 'image'],
    ]);

    // Handle image upload if a new image is provided
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $uploadedFile = $request->file('image');
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->move(public_path('images/users'), $fileName);
        $validated['image'] = 'images/users/' . $fileName;

        // Check and delete old image if it exists
        if ($user->image && file_exists(public_path($user->image))) {
            try {
                unlink(public_path($user->image)); // Delete old image file
                Log::info('Deleted old image:', ['old_image_path' => $user->image]);
            } catch (\Exception $e) {
                Log::error('Failed to delete old image:', ['error' => $e->getMessage(), 'old_image_path' => $user->image]);
            }
        }
    }

    // Hash the password if it is provided
    if (!empty($validated['password'])) {
        Log::info('Updating password for user:', ['user_id' => $user->id]);
        $validated['password'] = bcrypt($validated['password']);
    } else {
        unset($validated['password']); // Remove password if not provided
    }

    // Update the user with the validated data
    $user->update($validated);

    // Log user update success
    Log::info('User updated successfully:', ['user_id' => $user->id, 'updated_data' => $validated]);

    // Redirect with success message
    return redirect()
        ->route('users.edit', $user)
        ->withSuccess(__('User updated successfully!'));
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        //$this->authorize('delete', $user);

         if ($user->image) {
            $imagePath = public_path($user->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
