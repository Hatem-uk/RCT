<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewHouseAdded extends Notification
{
    use Queueable;

    protected $house;

    public function __construct($house)
    {
        $this->house = $house;
    }

    public function via($notifiable)
    {
        return ['mail']; // You can also add 'database' or 'sms' if needed
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New House Added')
            ->line('A new house has been added to the listing.')
            ->line('House Name: ' . $this->house->house_name)
            ->line('Price: $' . number_format($this->house->price, 2))
            ->action('View House', url('/houses/' . $this->house->id))
            ->line('Thank you for using our application!');
    }
}
