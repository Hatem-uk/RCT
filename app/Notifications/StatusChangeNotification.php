<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

class StatusChangeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $title;
    protected $body;
    protected $token;

    public function __construct($title, $body, $token)
    {
        $this->title = $title;
        $this->body = $body;
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['fcm'];
    }

    public function toFcm($notifiable)
    {
        $factory = (new Factory)->withServiceAccount(config('firebase.credentials.file'));
        $messaging = $factory->createMessaging();

        $message = CloudMessage::withTarget('token', $this->token)
            ->withNotification([
                'title' => $this->title,
                'body' => $this->body,
            ]);

        $messaging->send($message);
    }
}
