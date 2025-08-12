<?php

namespace App\Http\Requests\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class BillingInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'billing_name' => ['required', 'string', 'max:255'],
            'billing_address' => ['required', 'string', 'max:500'],
            'billing_country' => ['required', 'string', 'max:100'],
            'billing_phone' => ['required', 'string', 'max:20', 'regex:/^\+?[1-9]\d{1,14}$/'], // E.164
        ];
    }

    public function messages()
    {
        return [
            'billing_phone.regex' => 'Phone must be in international format (E.164). Example: +1234567890',
        ];
    }
}
