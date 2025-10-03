<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComplexUpdateRequest extends FormRequest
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
            'floorcount' => ['required', 'numeric'],
            'departmentcount' => ['required', 'numeric'],
            'build_id' => ['required', 'exists:builds,id'],
        ];
    }
}
