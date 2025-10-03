<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ProjectInfoController extends Controller
{
    public function getProjectInfo()
    {
        $data = [
            "project_info" => [
                "project_number" => "6763257958",
                "project_id" => "rct-app-88887",
                "storage_bucket" => "rct-app-88887.appspot.com",
            ],
            "client" => [
                [
                    "client_info" => [
                        "mobilesdk_app_id" => "1:6763257958:android:c56fd268f0feee71b64da7",
                        "android_client_info" => [
                            "package_name" => "com.example.rct"
                        ]
                    ],
                    "oauth_client" => [],
                    "api_key" => [
                        [
                            "current_key" => "AIzaSyBTCv4cexYolPqp4YgQSLcAtuUyTX1EJxQ"
                        ]
                    ],
                    "services" => [
                        "appinvite_service" => [
                            "other_platform_oauth_client" => []
                        ]
                    ]
                ]
            ],
            "configuration_version" => "1"
        ];

        return response()->json($data, 201);
    }
}
