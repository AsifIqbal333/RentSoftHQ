<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PropertyRequest extends FormRequest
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
            'house_no' => 'required|string|max:255',
            'type' => 'required|in:Residential,Commercial',
            'location' => 'required|string|max:255',
            'note' => 'nullable|string|max:500',
            'rent' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif|max:5120',
        ];

        // For update requests, make image not required
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,jpg,png,gif|max:5120';
        } else {
            $rules['owner_id'] = [is_admin() ? 'required' : 'nullable', 'exists:users,id'];
            // For create requests, require image and make email unique
            $rules['image'] = 'required|image|mimes:jpeg,jpg,png,gif|max:5120';
        }

        return $rules;
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'house_no.required' => 'The property field is required.',
            'house_no.string' => 'The property must be a valid text.',
            'house_no.max' => 'The property may not be greater than 255 characters.',

            'type.required' => 'Please choose a property type.',
            'type.in' => 'The selected property type is invalid.',

            'location.required' => 'The location field is required.',
            'location.string' => 'The location must be a valid text.',
            'location.max' => 'The location may not be greater than 255 characters.',

            'note.string' => 'The note must be a valid text.',
            'note.max' => 'The note may not be greater than 500 characters.',

            'rent.required' => 'The rent field is required.',
            'rent.numeric' => 'The rent must be a valid number.',
            'rent.min' => 'The rent must be at least 0.',

            'image.required' => 'Please upload an image.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, jpg, png, gif.',
            'image.max' => 'The image may not be greater than 5MB.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'house_no' => 'property',
            'type' => 'property type',
            'location' => 'location',
            'note' => 'note',
            'rent' => 'rent amount',
            'image' => 'property image',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Additional custom validation logic can be added here

            // Example: Check if rent is reasonable for the property type
            // if ($this->type === 'Commercial' && $this->rent < 1000) {
            //     $validator->errors()->add('rent', 'Commercial properties typically have higher rent amounts.');
            // }

            // Example: Validate property naming convention
            if ($this->house_no && !preg_match('/^[A-Za-z0-9\s\-\/]+$/', $this->house_no)) {
                $validator->errors()->add('house_no', 'Property name contains invalid characters.');
            }
        });
    }
}
