<?php

namespace App\Http\Requests\Onboarding;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\OnboardingSession;
use App\Models\Tenant;

class CompanyDetailsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reserved = ['admin', 'www', 'landlord'];

        return [
            'company_name' => ['required', 'string', 'max:255'],
            'subdomain' => [
                'required',
                'regex:/^[a-z0-9-]+$/',
                'max:50',
                function ($attribute, $value, $fail) use ($reserved) {
                    $value = strtolower(trim($value));

                    if (in_array($value, $reserved)) {
                        $fail("The {$attribute} is reserved.");
                    }

                    $existsInSessions = OnboardingSession::where('subdomain', $value)->exists();
                    $existsInTenants = Tenant::where('domain', 'LIKE', $value . '.%')->exists();

                    if ($existsInSessions || $existsInTenants) {
                        $fail('This subdomain is already taken.');
                    }
                }
            ],
            'industry' => ['nullable', 'string', 'max:100'],
            'company_size' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages()
    {
        return [
            'subdomain.regex' => 'Subdomain can only contain lowercase letters, numbers, and hyphens.',
        ];
    }
}
