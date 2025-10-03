<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DesignStoreRequest extends FormRequest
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
            'name' => ['required', 'max:255', 'string'],
 'image' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'image1' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'image2' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'image3' => 'nullable|file|mimes:jpeg,png,jpg,gif',
            'description' => ['required', 'string'],
        ];
    }
}