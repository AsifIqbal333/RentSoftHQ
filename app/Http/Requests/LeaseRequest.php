<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class LeaseRequest extends FormRequest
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

        return [
            'property_id' => ['required', 'integer', 'exists:properties,id'],
            'tenant_id' => ['required', 'integer', 'exists:tenants,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'start_date' => ['required', 'date'],
            'due_date' => ['required', 'integer'],
            'grace_days' => ['required', 'integer'],
            'owner_id' => $this->isMethod('PUT') || $this->isMethod('PATCH') ? ['nullable'] : [is_admin() ? 'required' : 'nullable', 'exists:users,id']
        ];


    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'property_id.required' => 'Please select a property.',
            'property_id.exists' => 'The selected property does not exist.',
            'tenant_id.required' => 'Please select a tenant.',
            'tenant_id.exists' => 'The selected tenant does not exist.',
            'amount.required' => 'The lease amount is required.',
            'amount.numeric' => 'The amount must be a valid number.',
            'amount.min' => 'The amount must be greater than or equal to 0.',
            'amount.regex' => 'The amount format is invalid (maximum 2 decimal places).',
            'start_date.required' => 'The start date is required.',
            'start_date.date' => 'Please enter a valid date.',
            'due_date.required' => 'The due date is required.',
            'grace_days.required' => 'Thegrace days is required.',
        ];
    }

    /**
     * Get validated data with additional processing.
     *
     * @param array|null $keys
     * @return array
     */
    public function validated($keys = null, $default = null): array
    {
        $validated = parent::validated($keys);

        if (isset($validated['start_date'])) {
            $validated['started_at'] = Carbon::parse($validated['start_date']);
            $validated['ended_at'] = Carbon::parse($validated['start_date'])->addYear();
            unset($validated['start_date']);
        }

        return $validated;
    }
}
