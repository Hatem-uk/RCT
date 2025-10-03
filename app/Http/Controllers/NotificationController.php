<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\House;
use App\Models\Order;
use App\Models\Schema;
use App\Models\RawLand;
use Illuminate\View\View;
use App\Models\OldBuilding;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Traits\NewFirebaseTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\NotificationStoreRequest;
use App\Http\Requests\NotificationUpdateRequest;
use Illuminate\Support\Facades\Auth; // Import the Auth facade

class NotificationController extends Controller
{
    use NewFirebaseTrait;
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    //$this->authorize('view-any', Notification::class);

    $search = $request->get('search', '');

    // Fetch all notifications with pagination
    $notifications = DB::table('notifications')
        ->when($search, function ($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                ->orWhere('message', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(20); // Correct placement of paginate()

    return view('app.notifications.index', compact('notifications', 'search'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Notification::class);

        $users = User::pluck('name', 'id');
        $orders = Order::pluck('location', 'id');

        return view('app.notifications.create', compact('users', 'orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NotificationStoreRequest $request): RedirectResponse
    {
        // Validate the request
        $validated = $request->validated();

        // Create the notification
        $notification = Notification::create($validated);

        // Find the user
        $user = User::find($request->user_id);

        if ($user) {
            // Increment the notification count for the user
            $user->notification_count += 1; // Increment by 1
            $user->save();

            // Log the increment
            Log::info('Notification count incremented', ['user_id' => $user->id, 'new_count' => $user->notification_count]);

            // Send FCM notification if the user has an FCM token
            if ($user->fcm_token != null) {
                $this->sendFcmNotification(
                    $user,
                    'Your order status has been changed to ' . $request->status,
                    $request->text,
                    $request->order_id,
                    'order'
                );
            }
        }

        return redirect()
            ->route('notifications.edit', $notification)
            ->withSuccess(__('crud.common.created'));
    }

    public function clearNotificationCount(Request $request): JsonResponse
    {
        // Validate the input
        $validatedData = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        // Find the user
        $user = User::find($validatedData['user_id']);

        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        // Get the current notification count before clearing
        $count = $user->notification_count;

        // Reset the notification count to 0
        $user->notification_count = 0;
        $user->save();

        // Log the clearing
        Log::info('Notification count cleared', ['user_id' => $user->id, 'cleared_count' => $count]);

        // Return the count before clearing
        return response()->json([
            'user_id' => $user->id,
            'cleared_count' => $count,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $notification = DB::table('notifications')->find($id);

        if (!$notification) {
            abort(404);
        }

        $notificationData = json_decode($notification->data);
        // return ([$notification,$notificationData]);

        $relatedData = $this->getRelatedData($notificationData);
        $user_files = $relatedData->user_files ?? [];
        $admin_files = $relatedData->admin_files ?? [];
        return view('app.notifications.show', compact('notification', 'notificationData', 'relatedData', 'user_files', 'admin_files'));
    }

    private function getRelatedData($data)
{
    // Ensure $data is not null and has a 'data' property
    if (!$data || !isset($data->data->id) || !$data->type) {
        return null;
    }

    $model = null;
    $id = $data->data->id;

    switch ($data->type) {
        case 'rawland':
            $model = RawLand::find($id);
            break;
        case 'oldbuilding':
            $model = OldBuilding::find($id);
            break;
        case 'formschema':
            $model = Schema::find($id);
            break;
        case 'houses':
            $model = House::find($id);
            break;
        case 'orders':
            $model = Order::find($id);
            break;
        default:
            $model = null;
            break;
    }

    return $model;
}




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Notification $notification): View
    {
        //$this->authorize('update', $notification);

        $admins = User::pluck('name', 'id');
        $orders = Order::pluck('location', 'id');

        return view(
            'app.notifications.edit',
            compact('notification', 'users', 'orders')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        NotificationUpdateRequest $request,
        Notification $notification
    ): RedirectResponse {
        //$this->authorize('update', $notification);

        $validated = $request->validated();

        $notification->update($validated);

        return redirect()
            ->route('notifications.edit', $notification)
            ->withSuccess(__('crud.common.saved'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notification $notification)
    {
        $notification->delete();

        return redirect()
            ->route('notifications.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
