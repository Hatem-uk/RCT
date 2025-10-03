<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HouseCreatedEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $typeEmail;

    public $username;
    public $email;
    public $house_type;
    public $house_name;
    public $price;
    public $city_name;
    public $description;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($typeEmail,$username, $email, $house_type, $house_name, $price, $city_name, $description)
    {
        $this->typeEmail = $typeEmail;
        $this->username = $username;
        $this->email = $email;
        $this->house_type = $house_type;
        $this->house_name = $house_name;
        $this->price = $price;
        $this->city_name = $city_name;
        $this->description = $description;
            

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.houseCreated')
                    ->subject('New House Created')
                    ->with([
                        
                      'typeEmail' => $this->typeEmail,

                        'username' => $this->username,
                        'email' => $this->email,
                        'house_type' => $this->house_type,
                        'house_name' => $this->house_name,
                        'price' => $this->price,
                        'city_name' => $this->city_name,
                        'description' => $this->description,
                    ]);
    }
}
