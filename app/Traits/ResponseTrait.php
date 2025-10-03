<?php

namespace App\Traits;

trait ResponseTrait
{
    public function successResponse($data, $status = 200, $message = 'success') {
        return response()->json(['data' => $data, 'status' => $status, 'message' => $message]);
    }

    public function errorResponse($data, $status = 400, $message = 'error') {
        return response()->json(['data' => $data, 'status' => $status, 'message' => $message]);
    }
}
