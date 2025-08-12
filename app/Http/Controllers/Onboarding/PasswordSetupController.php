<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Onboarding\PasswordSetupRequest;
use App\Models\OnboardingSession;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class PasswordSetupController extends Controller
{
    public function show()
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        // Restrict access if step 1 not completed
        if (!$session || $session->current_step < 1) {
            return redirect()->route('onboarding.step1.show');
        }

        return view('onboarding.step2', [
            'session' => $session
        ]);
    }

    public function store(PasswordSetupRequest $request)
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 1) {
            return redirect()->route('onboarding.step1.show');
        }

        // Hash and store password
        $session->password = Hash::make($request->input('password'));
        $session->current_step = max($session->current_step, 2); // advance step
        $session->save();

        return redirect()->route('onboarding.step3.show');
    }
}
