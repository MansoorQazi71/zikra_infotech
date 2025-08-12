<?php

namespace App\Http\Requests\Onboarding;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\OnboardingSession;
use App\Models\Tenant;

class AccountInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Check uniqueness across onboarding sessions and tenants
                    $existsInSessions = OnboardingSession::where('email', $value)->exists();
                    $existsInTenants = Tenant::where('data->admin_email', $value)->exists();

                    if ($existsInSessions || $existsInTenants) {
                        $fail('This email is already registered.');
                    }
                }
            ],
        ];
    }
}
