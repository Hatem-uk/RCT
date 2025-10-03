<?php

namespace App\Helpers;

use Carbon\Carbon;

class Helper
{
    public static function translateData($request, $arabic, $english)
    {
        return ['ar' => $request->input($arabic), 'en' => $request->input($english)];
    }

    public static function messageSuccess($type)
    {
        return ['type' => 'success', 'title' => __('Success!'), 'message' => __("$type successfully.")];
    }

    public static function customMessage($type, $key, $msg)
    {
        return ['type' => $type, 'title' => __($key), 'message' => __($msg)];
    }

    public static function messageError()
    {
        return ['type' => 'error', 'title' => __('Error!'), 'message' => __('Something went wrong.')];
    }

    public static function messageErrorException($ex)
    {
        return ['type' => 'danger', 'title' => __('Error!'), 'message' => $ex->getMessage()];
    }

    public static function statusShow($status)
    {
        switch ($status) {
            case '1':
                return '<span class="badge badge-success">' . __("Active") . '</span>';
            case '0':
                return '<span class="badge badge-danger">' . __("Inactive") . '</span>';
            case 'approved':
                return '<span class="badge badge-success">' . __("Approved") . '</span>';
            case 'disapproved':
                return '<span class="badge badge-danger">' . __("Disapproved") . '</span>';
            default:
                return '<span class="badge badge-secondary">' . __("Unknown") . '</span>';
        }
    }

    public static function uploadFile($file, $dir)
    {

        // Get the file's original extension
        $extension = $file->getClientOriginalExtension();

        // Generate a unique name using UUID or any logic (e.g., timestamp)
        $filename = str()->uuid() . '.' . $extension;

        // Store the file in the 'uploads' directory
        $file->move(public_path("attachments/$dir"), $filename);

        return "attachments/$dir/$filename";

    }

    public static function formatDate($date, $format = 'Y-m-d')
    {
        return Carbon::parse($date)->format($format);
    }

}
