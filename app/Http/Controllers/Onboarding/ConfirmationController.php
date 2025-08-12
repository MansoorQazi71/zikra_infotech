<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Jobs\ProvisionTenantJob;
use App\Models\OnboardingSession;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ConfirmationController extends Controller
{
    public function show()
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 4) {
            return redirect()->route('onboarding.step4.show');
        }

        return view('onboarding.step5', ['session' => $session]);
    }

    public function store()
    {
        $token = Session::get('onboarding_token');
        $session = $token ? OnboardingSession::where('token', $token)->first() : null;

        if (!$session || $session->current_step < 4) {
            Log::warning('Invalid session or step too low.', [
                'exists' => (bool) $session,
                'current_step' => $session->current_step ?? null
            ]);
            return redirect()->route('onboarding.step4.show');
        }

        // Log start of provisioning
        Log::info('Starting provisioning for session ID: ' . $session->id);

        // Run the provisioning job synchronously to meet the redirect requirement
        ProvisionTenantJob::dispatchSync($session);
        Log::info('ProvisionTenantJob completed for session ID: ' . $session->id);

        // Clean up the onboarding session data from the database
        $session->delete();

        // Clear the onboarding token from the user's session
        Session::forget('onboarding_token');
        Log::info('Session data cleaned up. Preparing redirect.');
        
        // Build the tenant URL based on the subdomain
        $tenantUrl = 'http://' . $session->subdomain . '.myapp.test:8000'.'tenent';

        Log::info('Redirecting user to tenant URL.', ['url' => $tenantUrl]);

        return redirect()->away($tenantUrl);
    }
}