<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Onboarding\BillingInfoRequest;
use App\Models\OnboardingSession;
use Illuminate\Support\Facades\Session;

class BillingInfoController extends Controller
{
    public function show()
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 3) {
            return redirect()->route('onboarding.step3.show');
        }

        return view('onboarding.step4', ['session' => $session]);
    }

    public function store(BillingInfoRequest $request)
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 3) {
            return redirect()->route('onboarding.step3.show');
        }

        $data = $request->validated();

        $session->billing_name = $data['billing_name'];
        $session->billing_address = $data['billing_address'];
        $session->billing_country = $data['billing_country'];
        $session->billing_phone = $data['billing_phone'];
        $session->current_step = max($session->current_step, 4);
        $session->save();

        return redirect()->route('onboarding.step5.show');
    }
}
