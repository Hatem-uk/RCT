<?php

namespace App\Http\Controllers\Api;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Http\Resources\NotificationCollection;
use App\Http\Requests\NotificationStoreRequest;
use App\Http\Requests\NotificationUpdateRequest;
use App\Models\User;
use App\Traits\NewFirebaseTrait;

class NotificationController extends Controller
{

    use NewFirebaseTrait;
    public function index(Request $request): NotificationCollection
    {
        //$this->authorize('view-any', Notification::class);

        $search = $request->get('search', '');

        $notifications = Notification::search($search)
            ->latest()
            ->paginate();

        return new NotificationCollection($notifications);
    }

    public function store(
        NotificationStoreRequest $request
    ): NotificationResource {
        //$this->authorize('create', Notification::class);

        $validated = $request->validated();

        $notification = Notification::create($validated);

        return new NotificationResource($notification);
    }

    public function show(
        Request $request,
        Notification $notification
    ): NotificationResource {
        //$this->authorize('view', $notification);

        return new NotificationResource($notification);
    }

    public function update(
        NotificationUpdateRequest $request,
        Notification $notification
    ): NotificationResource {
        //$this->authorize('update', $notification);

        $validated = $request->validated();

        $notification->update($validated);

        return new NotificationResource($notification);
    }

    public function destroy(
        Request $request,
        Notification $notification
    ): Response {
        //$this->authorize('delete', $notification);

        $notification->delete();

        return response()->noContent();
    }




    public function show_notifications()
{
    $user = auth()->user() ?? User::find(1);

    // Fetch notifications ordered by creation date (newest first)
    $notifications = $user->notifications()->orderBy('created_at', 'desc')->paginate(100);

    $notifications->getCollection()->transform(function ($notification) {
        if (isset($notification->data['data']['file'])) {
            $notification->file = asset($notification->data['data']['file']);
        }
        return [
            'id' => $notification->id,
            'notification' => $notification->data,
            'file' => $notification->file ?? null,
            'created_at' => $notification->created_at,
            'is_read' => $notification->is_read ?? false
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Notifications fetched successfully',
        'notifications' => $notifications->items(),
        'pagination' => [
            'total' => $notifications->total(),
            'count' => $notifications->count(),
            'per_page' => $notifications->perPage(),
            'current_page' => $notifications->currentPage(),
            'total_pages' => $notifications->lastPage()
        ]
    ]);
}


    public function test_notifications($id)
    {


        $user = User::find($id);

        return $this->sendFcmNotification($user);
    }
}
