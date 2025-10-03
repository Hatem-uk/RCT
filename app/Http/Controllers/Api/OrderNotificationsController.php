<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Http\Resources\NotificationCollection;

class OrderNotificationsController extends Controller
{
    public function index(
        Request $request,
        Order $order
    ): NotificationCollection {
        //$this->authorize('view', $order);

        $search = $request->get('search', '');

        $notifications = $order
            ->notifications()
            ->search($search)
            ->latest()
            ->paginate();

        return new NotificationCollection($notifications);
    }

    public function store(Request $request, Order $order): NotificationResource
    {
        //$this->authorize('create', Notification::class);

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'status' => ['nullable', 'in:approved,disapproved,pending'],
            'text' => ['required', 'max:255', 'string'],
        ]);

        $notification = $order->notifications()->create($validated);

        return new NotificationResource($notification);
    }
}
