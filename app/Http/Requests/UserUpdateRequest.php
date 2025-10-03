<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
            'email' => [
                'required',
                Rule::unique('users', 'email')->ignore($this->user),
                'email',
            ],
            'phone' => ['required', 'string'],  // Make phone required
            'fcm_token' => ['nullable'],
            'phone_verified_at' => ['nullable'],
            'password' => ['nullable'],  // Password can still be optional
            'roles' => 'array',
        ];
    }
}
