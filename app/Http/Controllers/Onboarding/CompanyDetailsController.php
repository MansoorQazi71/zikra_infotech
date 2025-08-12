<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Onboarding\CompanyDetailsRequest;
use App\Models\OnboardingSession;
use App\Models\Tenant;
use Illuminate\Support\Facades\Session;

class CompanyDetailsController extends Controller
{
    public function show()
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 2) {
            return redirect()->route('onboarding.step2.show');
        }

        return view('onboarding.step3', ['session' => $session]);
    }

    public function store(CompanyDetailsRequest $request)
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 2) {
            return redirect()->route('onboarding.step2.show');
        }

        $data = $request->validated();

        $session->company_name = $data['company_name'];
        $session->subdomain = strtolower(trim($data['subdomain']));
        $session->company_meta = [
            'industry' => $data['industry'] ?? null,
            'company_size' => $data['company_size'] ?? null,
            'logo' => null // file upload handling can be added later
        ];
        $session->current_step = max($session->current_step, 3);
        $session->save();

        return redirect()->route('onboarding.step4.show');
    }
}
