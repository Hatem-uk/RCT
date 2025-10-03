<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Http\Resources\NotificationCollection;

class UserNotificationsController extends Controller
{
    public function index(Request $request, User $user): NotificationCollection
    {
        //$this->authorize('view', $user);

        $search = $request->get('search', '');

        $notifications = $user
            ->notifications()
            ->search($search)
            ->latest()
            ->paginate();

        return new NotificationCollection($notifications);
    }

    public function store(Request $request, User $user): NotificationResource
    {
        //$this->authorize('create', Notification::class);

        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'status' => ['nullable', 'in:approved,disapproved,pending'],
            'text' => ['required', 'max:255', 'string'],
        ]);

        $notification = $user->notifications()->create($validated);

        return new NotificationResource($notification);
    }

    public function show_notifications()
    {
        $notifications = auth()->user()->notifications->paginate(10);
        $notifications->getCollection()->transform(function ($notification) {
            // $notification->image_path = asset($notification->image_path);
            return $notification;
        });

        return response()->json([
            'success' => true,
            'message' => 'Notifications fetched successfully',
            'data' => $notifications->items(),
            'pagination' => [
                'total' => $notifications->total(),
                'count' => $notifications->count(),
                'per_page' => $notifications->perPage(),
                'current_page' => $notifications->currentPage(),
                'total_pages' => $notifications->lastPage()
            ]
        ]);
    }
}
