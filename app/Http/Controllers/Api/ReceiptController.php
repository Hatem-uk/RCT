<?php

namespace App\Http\Controllers\Api;

use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReceiptResource;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\ReceiptCollection;
use App\Http\Requests\ReceiptStoreRequest;
use App\Http\Requests\ReceiptUpdateRequest;

class ReceiptController extends Controller
{
    public function index(Request $request): ReceiptCollection
    {
        //$this->authorize('view-any', Receipt::class);

        $search = $request->get('search', '');

        $receipts = Receipt::search($search)
            ->latest()
            ->paginate();

        return new ReceiptCollection($receipts);
    }

    public function store(ReceiptStoreRequest $request): ReceiptResource
    {
        //$this->authorize('create', Receipt::class);

        $validated = $request->validated();
                $imagePaths = [];

        if ($request->hasFile('file') && $request->file('file')->isValid()) {
 $uploadedFile = $request->file('file');
                $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
                $filePath = $uploadedFile->move(public_path('images/receipts'), $fileName); // Store the file in 'public/images/receipts'

                // Add the file path to imagePaths
                $imagePaths['file'] = 'images/receipts/' . $fileName; // Correct path for storing in DB
        }
        $validated = array_merge($validated, $imagePaths);

        $receipt = Receipt::create($validated);

        return new ReceiptResource($receipt);
    }

    public function show(Request $request, Receipt $receipt): ReceiptResource
    {
        //$this->authorize('view', $receipt);

        return new ReceiptResource($receipt);
    }

    public function update(
        ReceiptUpdateRequest $request,
        Receipt $receipt
    ): ReceiptResource {
        //$this->authorize('update', $receipt);

        $validated = $request->validated();

    if ($request->hasFile('file') && $request->file('file')->isValid()) {
            try {
            // Delete old file if it exists
            if ($receipt->file && Storage::exists($receipt->file)) {
                Storage::delete($receipt->file);
            }

            // Store new file in 'public/images/receipts' directory
            $uploadedFile = $request->file('file');
            $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
            $filePath = $uploadedFile->move(public_path('images/receipts'), $fileName);

            // Update file path for storing in DB
            $imagePaths['file'] = 'images/receipts/' . $fileName;

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'File upload failed: ' . $e->getMessage()])
                ->withInput();
        }
    }

    // Merge file paths into validated data
    $validated = array_merge($validated, $imagePaths);

    // Update receipt with validated data
    $receipt->update($validated);

        return new ReceiptResource($receipt);
    }

    public function destroy(Request $request, Receipt $receipt): Response
    {
        //$this->authorize('delete', $receipt);

    // Delete file if it exists
    if ($receipt->file) {
        $filePath = public_path($receipt->file);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }
    }

    // Delete the receipt record
    $receipt->delete();

        return response()->noContent();
    }
}
