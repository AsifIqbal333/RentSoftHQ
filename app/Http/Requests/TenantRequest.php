<?php

namespace App\Http\Requests;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class TenantRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'driving_licence' => 'nullable|image|mimes:jpeg,png,jpg,gif,pdf|max:2048',
        ];

        // For update requests, make image not required
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['active'] = 'required|in:0,1';

            // Make email unique but exclude current record
            if ($this->route('tenant')) {
                $tenant = Tenant::select(['user_id'])->find($this->route('tenant')->id);
                $rules['email'] = 'nullable|email|max:255|unique:users,email,' . $tenant->user_id;
            }
        } else {
            $rules['owner_id'] = [is_admin() ? 'required' : 'nullable', 'exists:users,id'];
            // For create requests, require image and make email unique
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['email'] = 'nullable|email|max:255|unique:users,email';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'first_name.string' => 'The first name must be a string.',
            'first_name.max' => 'The first name may not be greater than 255 characters.',

            'last_name.required' => 'The last name field is required.',
            'last_name.string' => 'The last name must be a string.',
            'last_name.max' => 'The last name may not be greater than 255 characters.',

            'phone_number.string' => 'The phone number must be a string.',
            'phone_number.max' => 'The phone number may not be greater than 20 characters.',

            'email.email' => 'The email must be a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'email.unique' => 'The email has already been taken.',

            'address.string' => 'The address must be a string.',
            'address.max' => 'The address may not be greater than 500 characters.',

            'image.required' => 'The image field is required.',
            'image.image' => 'The image must be an image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image.max' => 'The image may not be greater than 2MB.',

            'driving_licence.image' => 'The driving licence must be an image file.',
            'driving_licence.mimes' => 'The driving licence must be a file of type: jpeg, png, jpg, gif, pdf.',
            'driving_licence.max' => 'The driving licence may not be greater than 2MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'first_name' => 'first name',
            'last_name' => 'last name',
            'phone_number' => 'phone number',
            'driving_licence' => 'driving licence',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Trim whitespace from string fields
        $this->merge([
            'first_name' => trim($this->first_name ?? ''),
            'last_name' => trim($this->last_name ?? ''),
            'phone_number' => trim($this->phone_number ?? ''),
            'email' => trim($this->email ?? ''),
            'address' => trim($this->address ?? ''),
        ]);
    }
}
