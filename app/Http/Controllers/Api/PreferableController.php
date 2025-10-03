<?php

namespace App\Http\Controllers\Api;

use App\Models\Preferable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\PreferableResource;
use App\Http\Resources\PreferableCollection;
use App\Http\Requests\PreferableStoreRequest;
use App\Http\Requests\PreferableUpdateRequest;
use Illuminate\Support\Facades\Auth; // Import the Auth facade
use Illuminate\Support\Facades\File; // Import the File facade
use App\Traits\ResponseTrait;

class PreferableController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        $locale = app()->getLocale();

        // Retrieve data from the Preferable model
        $data = Preferable::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform data
        $data = $data->map(function ($preferable) use ($locale) {
            return [
                'id' => $preferable->id,
                'description' => $preferable->getTranslation('description', $locale, false) ?? $preferable->getTranslation('description', 'en'),
                'orderNumber' => $preferable->orderNumber,
                'user_id' => $preferable->user_id,
                'file' => url($preferable->file),  // Assuming file is a URL or path to the file
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all Preferables")
            : $this->errorResponse("No Preferables found", 404);
    }


    public function store(PreferableStoreRequest $request): PreferableResource
    {
//      //$this->authorize('create', Preferable::class);

  $validated = $request->validate([
            'description' => 'required|string',
            'orderNumber' => 'string',
            'user_id' => 'integer ',
                    'file' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf,doc,docx,xlsx', // Image validation

        ]);

           if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $uploadedFile = $request->file('file');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/Preferable'), $fileName);
            $validated['file'] = 'images/Preferable/' . $fileName;
        }
                $user = Auth::user(); // Alternatively, use auth()->user();

    $validated['user_id'] = $user->id; // Automatically set the authenticated user's ID

        $preferable = Preferable::create($validated);
        return new PreferableResource($preferable);
    }

    public function show($id)
{
    $locale = app()->getLocale();

    // Find the Preferable by ID
    $preferable = Preferable::find($id);

    // Check if the Preferable exists
    if (!$preferable) {
        return $this->errorResponse("Preferable not found", 404);
    }

    // Transform the Preferable data
    $data = [
        'id' => $preferable->id,
        'description' => $preferable->getTranslation('description', $locale, false) ?? $preferable->getTranslation('description', 'en'),
        'orderNumber' => $preferable->orderNumber,
        'user_id' => $preferable->user_id,
        'file' => url($preferable->file),  // Assuming file is a URL or path to the file
    ];

    // Return a successful response with the data
    return $this->successResponse($data, 200, "Successfully fetched the Preferable");
}


    public function update(
        PreferableUpdateRequest $request,
        Preferable $preferable
    ): PreferableResource {
       //$this->authorize('update', $preferable);

        $validated = $request->validated();
       if ($request->hasFile('file') && $request->file('file')->isValid()) {
            // Delete the old image
            if ($preferable->file) {
                $oldImagePath = public_path($preferable->file);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image in 'public/images/Preferable'
            $uploadedFile = $request->file('file');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/Preferable'), $fileName);
            $validated['file'] = 'images/Preferable/' . $fileName;
        }


        $preferable->update($validated);

        return new PreferableResource($preferable);
    }

    public function destroy(Request $request, Preferable $preferable): Response
    {  //$this->authorize('delete', $preferable);
   if ($preferable->file) {
            $imagePath = public_path($preferable->file);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $preferable->delete();

        return response()->noContent();
    }
}
