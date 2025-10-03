<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $username;
    public $email;
    public $subject;
    public $description;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($name, $email, $subject, $message)
    {
         $this->username = $name; // اسم المرسل
         $this->email = $email;
         $this->subject = $subject; // موضوع الرسالة
         $this->description = $message; // محتوى الرسالة
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('📩 ' . $this->subject) // هنا يضاف موضوع المستخدم
        ->view('emails.contactCreated')
                    ->with([
                        'typeEmail' => 'بيانات التواصل',
                        'username' => $this->username,
                        'email' => $this->email,
                        'type' => 'تواصل',
                        'subject' => $this->subject,
                         'name' => 'موقع RCT',
                        'description' => $this->description,
                    ]);
    }
}
