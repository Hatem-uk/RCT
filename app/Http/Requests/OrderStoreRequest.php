<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'cost' => ['nullable', 'string'],
            'lat' => ['nullable', 'string'],
            'long' => ['nullable', 'string'],
            'location' => ['nullable', 'string'],
            'area' => ['nullable', 'string'],
            'main_type' => ['nullable', 'string'],
            'status' => [ 'in:pending,canceled,accepted'],
            'agreement' => [  'in:no,yes,pending'],
            'number' => [    'string'],
            'identity_number' => [ 'nullable',  'string'],
            'client_birth' => [  'nullable', 'string'],
            'user_id' => ['nullable', 'exists:users,id'],
            'areaspace_id' => ['nullable', 'exists:areaspaces,id'],
            'build_id' => ['nullable' ],
            'buildtype_id' => ['nullable', 'exists:buildtypes,id'],
            'design_id' => ['nullable', 'exists:designs,id'],
            'sketch_id' => ['nullable', 'exists:sketches,id'],
            'landcheckimage' => ['image',   'nullable'],
            'preferable_id' => ['nullable', 'exists:preferables,id'],
            'electronicimage' => ['required','image'],
            'receipt_id' => ['nullable', 'exists:receipts,id'],
            'nationalidimage' => ['required','image'],
            'product_id' => ['nullable', 'exists:products,id'],
        ];
    }
}
