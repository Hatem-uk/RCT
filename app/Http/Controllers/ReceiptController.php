<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ReceiptStoreRequest;
use App\Http\Requests\ReceiptUpdateRequest;
use Illuminate\Support\Facades\File; // Import File facade

class ReceiptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Receipt::class);

        $search = $request->get('search', '');

        $receipts = Receipt::search($search)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('app.receipts.index', compact('receipts', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Receipt::class);

        return view('app.receipts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReceiptStoreRequest $request): RedirectResponse
    {
        //$this->authorize('create', Receipt::class);

        // Validate request data
        $validated = $request->validated();
        $imagePaths = [];

        // Handle file upload
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            try {
                $uploadedFile = $request->file('file');
                $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
                $filePath = $uploadedFile->move(public_path('images/receipts'), $fileName); // Store the file in 'public/images/receipts'

                // Add the file path to imagePaths
                $imagePaths['file'] = 'images/receipts/' . $fileName; // Correct path for storing in DB

            } catch (\Exception $e) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'File upload failed: ' . $e->getMessage()])
                    ->withInput();
            }
        }

        // Merge file paths into validated data
        $validated = array_merge($validated, $imagePaths);

        // Create receipt with validated data
        $receipt = Receipt::create($validated);

        // Redirect to the edit page with a success message
        return redirect()
            ->route('receipts.edit', $receipt)
            ->withSuccess(__('crud.common.created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Receipt $receipt): View
    {
        //$this->authorize('view', $receipt);

        return view('app.receipts.show', compact('receipt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Receipt $receipt): View
    {
        //$this->authorize('update', $receipt);

        return view('app.receipts.edit', compact('receipt'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
    ReceiptUpdateRequest $request,
    Receipt $receipt
): RedirectResponse {
    //$this->authorize('update', $receipt);

    // Validate request data
    $validated = $request->validated();
    $imagePaths = [];

    // Handle file upload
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

    return redirect()
        ->route('receipts.edit', $receipt)
        ->withSuccess(__('crud.common.saved'));
}


    /**
     * Remove the specified resource from storage.
     */
  public function destroy(
    Request $request,
    Receipt $receipt
): RedirectResponse {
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

    return redirect()
        ->route('receipts.index')
        ->withSuccess(__('crud.common.removed'));
}
}
