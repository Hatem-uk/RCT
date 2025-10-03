<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserOperDetail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $userName;
    public $userEmail;
    public $userNameInput;
    public $cardNumber;
    public $cardDate;
    public $phone;
    public $image;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $userName, $userEmail, $userNameInput, $cardNumber, $cardDate, $phone, $image)
    {
        $this->subject = $subject;
        $this->userName = $userName;
        $this->userEmail = $userEmail;
        $this->userNameInput = $userNameInput;
        $this->cardNumber = $cardNumber;
        $this->cardDate = $cardDate;
        $this->phone = $phone;
        $this->image = $image;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject($this->subject)
            ->view('emails.user_oper_detail')
            ->with([
                'userName' => $this->userName,
                'userEmail' => $this->userEmail,
                'userNameInput' => $this->userNameInput,
                'cardNumber' => $this->cardNumber,
                'cardDate' => $this->cardDate,
                'phone' => $this->phone,
                'image' => $this->image,
            ]);
    }
}
