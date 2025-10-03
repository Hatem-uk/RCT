<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
class EmailController extends Controller
{
    public function sendEmail()
    {
      $toEmail="hatimrabea@gmail.com";
      $message="lorem";

     $response= Mail::to($toEmail)->send(new WelcomeEmail($message));
     dd($response);
    }
}
