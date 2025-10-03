<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController1 extends Controller
{
    public function notify($title,$body,$device_key)
    {
        $url = 'https://fcm.googleapis.com/fcm/send'; // FCM endpoint URL
     $serverKey=env('serverkey','sync');
     $dataArr = array(
        'click_action' => 'Flutter NotificationController1',
        'status' => 'done',
     );
     $data=[
        'registration_id' => $device_key,
        'notification' => [
            'title' => $title,
            'body' => $body,
            'sound' => 'default',
        ],
        'data' => $dataArr,
        'priority' => 'high',
 
    ];
    $encodeddata= json_decode($data);
    $headers = array(
        'Authorization: key='. $serveKey,
        'Content-Type: application/json',
    );
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $encodeddata);
    $result = curl_exec($ch);

        if($result===FALSE){
            return[
                'message'=>'failed',
                "r"=>$result,
                "success"=>false,
            ];
        }
        curl_close($ch);
        return[
            'message'=>'success',
            "success"=>true,
        ];
    }


    public function testqueue(Request $request)
    {
$users=User::whereNotNull('device_key')->whereNotNull('delay')->get();
foreach ($users as $user) {
    dispatch(
        new NotificationScheduleJob(
            $user->name,
            "This is a test notification for useremail ". $user->email,
            $user->device_key
        )
        )->delay(now()->addMinutes($user->delay));
   
}

return response()->json(['message' => 'Notifications queued successfully.']);

    }



}
