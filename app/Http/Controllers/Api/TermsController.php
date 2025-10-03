<?php



namespace App\Http\Controllers\Api;

use App\Models\Terms;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\TermsResource;
use App\Http\Resources\TermsCollection;
use App\Http\Requests\TermsStoreRequest;
use App\Http\Requests\TermsUpdateRequest;
use App\Traits\ResponseTrait;

class TermsController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the Terms model
        $data = Terms::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $data->map(function ($term) use ($locale) {
            return [
                'id' => $term->id,
                'terms' => $term->getTranslation('terms', $locale, false) ?? $term->getTranslation('terms', 'en'),
                                             'created_at' => $term->created_at->format('Y-m-d H:i:s'),

            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Terms")
            : $this->errorResponse("No Terms found", 404);
    }

    public function show($id)
{
    $locale = app()->getLocale();

    // Find the Terms by ID
    $term = Terms::find($id);

    // Check if the Terms exists
    if (!$term) {
        return $this->errorResponse("Terms not found", 404);
    }

    // Transform the Terms data
    $data = [
        'id' => $term->id,
        'terms' => $term->getTranslation('terms', $locale, false) ?? $term->getTranslation('terms', 'en'),
    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the Terms");
}


    public function destroy(Request $request, Terms $terms): Response
    {
        $terms->delete();

        return response()->noContent();
    }
}
