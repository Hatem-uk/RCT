<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeleveryPrice;
use Illuminate\Support\Facades\Log;
use App\Helpers\Helper;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DeleveryPriceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->get('search', '');
        $sortOrder = $request->get('sort_order', 'asc');

        $sortOrder = in_array($sortOrder, ['asc', 'desc']) ? $sortOrder : 'asc';

        $deleveryPrices = DeleveryPrice::where('name', 'like', "%{$search}%")
            ->orderBy('id', $sortOrder)
            ->paginate(25)
            ->withQueryString();

        return view('delevery_price.index', compact('deleveryPrices'));
    }

    public function create(): View
    {
        return view('delevery_price.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $this->checkData($request);
            DeleveryPrice::create($data);

            return redirect()->route('delevery_price.index')->with('alert', Helper::messageSuccess('تم الإنشاء بنجاح'));
        } catch (\Exception $ex) {
            Log::error('Error storing DeleveryPrice:', ['error' => $ex->getMessage()]);
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    public function edit(DeleveryPrice $deleveryPrice): View
    {
        return view('delevery_price.edit', compact('deleveryPrice'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $deleveryPrice = DeleveryPrice::findOrFail($id);
            $data = $this->checkData($request);
            $deleveryPrice->update($data);

            return redirect()->route('delevery_price.index')->with('success', 'تم التحديث بنجاح');
        } catch (\Exception $ex) {
            return back()->with('alert', Helper::messageErrorException($ex));
        }
    }

    private function checkData(Request $request): array
    {
        return [
            'name'  => Helper::translateData($request, 'name_ar', 'name_en'),
            'price' => $request->input('price'),
        ];
    }
    public function show(Request $request, DeleveryPrice $DeleveryPrice): View
    {
        return view('DeleveryPrice.show', compact('DeleveryPrice'));
    }


    public function destroy(DeleveryPrice $deleveryPrice): RedirectResponse
    {
        if ($deleveryPrice->image) {
            $imagePath = public_path($deleveryPrice->image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $deleveryPrice->delete();

        return redirect()->route('delevery_price.index')->with('success', 'تم الحذف بنجاح');
    }
}
