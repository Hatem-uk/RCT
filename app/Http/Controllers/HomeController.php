<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Order;
use App\Models\Receipt;
use App\Models\Client;
use Notification;
use App\Notifications\SendEmailNotification;
use App\Traits\NewFirebaseTrait;

class HomeController extends Controller
{

  use NewFirebaseTrait;
  /**
   * Create a new controller instance.
   *
   * @return void
   */


  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {
    $users = User::get();
    $orders = Order::get();
    $receipts = Receipt::get();
    $clients = Client::get();

    return view('home', compact('users', 'orders', 'receipts', 'clients'));
  }

  // public function sendNotification()
  // {
  //   $user =User::all();
  //   $details=[
  //     'greeting' => 'New Order',
  //     'body' => 'You have a new order',
  //    'actiontext' => "helo there",
  //     'actionurl' => '/',
  //     'lastline'=>'lastline'
  //   ];
  // Notification::send($user,new SendEmailNotification($details));
  // dd('done');
  // }
  public function front()
  {
    return view('front');
  }
  public function welcome()
  {
    return view('welcome');
  }
  public function testNotification()
  {
    $user = User::find(1);

   return $this->sendFcmNotification($user);

    dd('done');
  }
}
