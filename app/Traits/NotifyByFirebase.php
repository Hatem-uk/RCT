<?php

namespace App\Traits;

use App\Notifications\MobileNotification;


trait NotifyByFirebase
{


    public function sendMobileNotification($receiver, $title, $message, $type, $token, $id)
    {
        $receiver->notify(new MobileNotification($title, $message, $id, $type));
        $this->sendFcmNotification($title, $message, $token);
    }



    public function sendFcmNotification($title, $body, $token, $sound = 'default', $id = null)
    {
        $SERVER_API_KEY = config('services.firebase.api-key');
        $url = 'https://fcm.googleapis.com/fcm/send';
        $extraData = [
            "sound" => $sound,
            "id" => $id,
        ];
        $data = [
            "registration_ids" => [$token],
            "notification" => [
                "title" => $title,
                "body" => $body,
                "sound" => $sound,
                "id" => $id,
            ],
            "data" => $extraData
        ];
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
