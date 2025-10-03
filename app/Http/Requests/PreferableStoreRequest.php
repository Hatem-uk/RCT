<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PreferableStoreRequest extends FormRequest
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
            'description' => 'required|string',
            'orderNumber' => 'required|string',
            // 'user_id' => 'required|exists:users,id', // Validate that user_id exists in users table
            'file' => 'nullable|mimes:jpeg,png,jpg,gif,svg,pdf,doc,docx,xlsx',
        ];
    }
}
