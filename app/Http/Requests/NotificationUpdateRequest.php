<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotificationUpdateRequest extends FormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'order_id' => ['required', 'exists:orders,id'],
            'status' => ['nullable', 'in:approved,disapproved,pending'],
            'text' => ['required', 'max:255', 'string'],
        ];
    }
}
