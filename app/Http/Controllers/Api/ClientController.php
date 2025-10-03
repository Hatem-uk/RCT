<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ClientCollection;
use App\Http\Requests\ClientStoreRequest;
use App\Http\Requests\ClientUpdateRequest;
use App\Traits\ResponseTrait;

class ClientController extends Controller
{
        use ResponseTrait;

  public function index()
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Fetch all clients
        $clients = Client::query()
            ->orderByDesc('created_at') // Order by latest creation date
            ->get();

        // Transform the data
        $data = $clients->map(function ($client) use ($locale) {
            return [
                'id' => $client->id,
                'name' => $client->getTranslation('name', $locale, false) ?? $client->getTranslation('name', 'en'),
                'description' => $client->getTranslation('description', $locale, false) ?? $client->getTranslation('description', 'en'),
                'image' => $client->image,
                'created_at' => $client->created_at->format('Y-m-d H:i:s'),
            ];
        });

        // Return a successful or error response
        return $data->isNotEmpty()
            ? $this->successResponse($data, 200, "Successfully fetched all clients")
            : $this->errorResponse("No clients found", 404);
    } catch (\Exception $ex) {
        \Log::error('Error fetching clients:', ['error' => $ex->getMessage()]);
        return $this->errorResponse('Failed to retrieve clients', 500);
    }
}



public function show($id)
{
    try {
        $locale = app()->getLocale(); // Get the current locale

        // Find the client by ID
        $client = Client::find($id);

        // Check if the client exists
        if (!$client) {
            return $this->errorResponse("Client not found", 404);
        }

        // Transform the client data
        $data = [
            'id' => $client->id,
            'name' => $client->getTranslation('name', $locale, false) ?? $client->getTranslation('name', 'en'),
            'description' => $client->getTranslation('description', $locale, false) ?? $client->getTranslation('description', 'en'),
            'image' => $client->image,
            'created_at' => $client->created_at->format('Y-m-d H:i:s'),
        ];

        // Return a successful response with the data
        return $this->successResponse($data, 200, "Successfully fetched the client");
    } catch (\Exception $ex) {
        \Log::error('Error fetching client:', ['error' => $ex->getMessage()]);
        return $this->errorResponse('Failed to retrieve the client', 500);
    }
}


    public function update(
        ClientUpdateRequest $request,
        Client $client
    ): ClientResource {
        //$this->authorize('update', $client);

        $validated = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete the old image
            if ($client->image) {
                $oldImagePath = public_path($client->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            // Store the new image in 'public/images/client'
            $uploadedFile = $request->file('image');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/client'), $fileName);
            $validated['image'] = 'images/client/' . $fileName;
        }

        $client->update($validated);

        return new ClientResource($client);
    }

    public function destroy(Request $request, Client $client): Response
    {
        //$this->authorize('delete', $client);

       if ($client->image) {
            $imagePath = public_path($client->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $client->delete();

        return response()->noContent();
    }
}
