<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\Onboarding\AccountInfoRequest;
use App\Models\OnboardingSession;
use Illuminate\Support\Facades\Session;

class AccountInfoController extends Controller
{
    public function show()
    {
        // Load from session if user is resuming
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        return view('onboarding.step1', [
            'session' => $session
        ]);
    }

    public function store(AccountInfoRequest $request)
    {
        $data = $request->validated();

        // Retrieve existing onboarding session or create new
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session) {
            $session = new OnboardingSession();
            $session->current_step = 1;
        }

        $session->fill([
            'full_name' => $data['full_name'],
            'email'     => $data['email']
        ]);

        $session->save();

        // Store token in session for resuming later
        Session::put('onboarding_token', $session->token);

        return redirect()->route('onboarding.step2.show');
    }
}
