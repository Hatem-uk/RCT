<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CooperationCreatedEmail extends Mailable
{
     use Queueable, SerializesModels;
    public $typeEmail;

    public $username;
    public $email;
  

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($typeEmail,$username, $email)
    {
        $this->typeEmail = $typeEmail;
        $this->username = $username;
        $this->email = $email;
       
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.cooperationCreated')
                    ->subject('New Cooperation')
                   ->with([
                        'username' => $this->username,
                        'email' => $this->email,
                        'typeEmail' => $this->typeEmail,

                    ]);
    }
}
