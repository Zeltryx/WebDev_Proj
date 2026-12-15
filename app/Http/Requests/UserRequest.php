<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email_address' => [
                'required',
                'email',
                'max:255',
                Rule::unique('authors', 'email_address')->ignore($userId),
            ],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'name.max' => 'Name must not exceed 255 characters.',
            'email_address.required' => 'Email is required.',
            'email_address.email' => 'Please enter a valid email address.',
            'email_address.unique' => 'This email is already used.',
            'status_id.exists' => 'Selected status is invalid.',
        ];
    }
}
