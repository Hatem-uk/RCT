<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ClientStoreRequest;
use App\Http\Requests\ClientUpdateRequest;
use App\Helpers\Helper;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        //$this->authorize('view-any', Client::class);

        $search = $request->get('search', '');

        $clients = Client::search($search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('app.clients.index', compact('clients', 'search'));
    }
 public function showFront()
    {
        $clients = Client::all();
        return view('front', compact('clients'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        //$this->authorize('create', Client::class);

        return view('app.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
{
    try {

        $data = $this->checkData($request); // Updated `checkData` method call
          $Client = Client::create($data); // Use `create` method directly

        return to_route('clients.index')->with('alert', Helper::messageSuccess('created'));
    } catch (\Exception $ex) {
        \Log::error('Error storing Client:', ['error' => $ex->getMessage()]);
        return back()->with('alert', Helper::messageErrorException($ex));
    }
}
public function update(Request $request, $id)
{
try {
    $client = Client::findOrFail($id);

    $data = self::checkData($request);
    $client->update($data);
    return to_route('clients.index')->with('success', 'تم التحديث بنجاح');
} catch (\Exception $ex) {
    return back()->with('alert', Helper::messageErrorException($ex));
}
}

private function checkData($request): array
{
    $data['name'] = Helper::translateData($request, 'name_ar', 'name_en');
        $data['description'] = Helper::translateData($request, 'description_ar', 'description_en');
         if ($request->hasFile('image')) {
            $data['image'] = Helper::uploadFile($request->file('image'), 'categories');
        }
        return $data;
    
}


    /**
     * Display the specified resource.
     */
    public function show(Request $request, Client $client): View
    {
        //$this->authorize('view', $client);

        return view('app.clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Client $client): View
    {
        //$this->authorize('update', $client);

        return view('app.clients.edit', compact('client'));
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Client $client): RedirectResponse
    {
        //$this->authorize('delete', $client);

        if ($client->image) {
            $imagePath = public_path($client->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->withSuccess(__('crud.common.removed'));
    }
}
