<?php

namespace App\Http\Requests;

use App\Enums\PaymentMode;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class LeasePaymentRequest extends FormRequest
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
            'paid_amount' => ['required', 'numeric'],
            'balance' => ['required', 'numeric'],
            'payment_date' => ['required', 'date'],
            'mode' => ['required', Rule::enum(PaymentMode::class)],
        ];
    }
}
