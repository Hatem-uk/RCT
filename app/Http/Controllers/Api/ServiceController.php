<?php
namespace App\Http\Controllers\Api;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    // Success response helper method
    public function successResponse($data, $statusCode = 200, $message = "Operation successful")
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    // Error response helper method
    public function errorResponse($data, $statusCode = 500, $message = "Operation failed")
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    public function index()
    {
        $locale = app()->getLocale();
        $data = Service::query()->where('status', 'active')->get();
        $data = $data->map(function ($item) use ($locale) {
            return [
                'id' => $item->id,
                'name' => $item->getTranslation('name', $locale, false) ?? $item->getTranslation('name', 'en'),
                'description' => $item->getTranslation('description', $locale, false) ?? $item->getTranslation('description', 'en'),
                'price' => $item->price ?? 0,
                'status' => $item->status,
                'created_at' => Helper::formatDate($item->created_at),
                'updated_at' => Helper::formatDate($item->updated_at),
            ];
        });

        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Services")
            : $this->errorResponse(null, 500, "Error fetching all Services");
    }

    public function serviceDetails()
    {
        $data = ServiceUser::query()->where('user_id', Auth::id())->with('service')->get();
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Services")
            : $this->errorResponse(null, 500, "Error fetching all Services");
    }
}
