<?php

namespace App\Jobs;

use App\Models\Tenant;
use App\Models\OnboardingSession;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Spatie\Multitenancy\Jobs\NotTenantAware;

class ProvisionTenantJob implements ShouldQueue, NotTenantAware
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $session;

    public function __construct(OnboardingSession $session)
    {
        $this->session = $session;
    }

    public function handle()
    {
        Log::info('ProvisionTenantJob started for: ' . $this->session->id);

        // Step 1: Create tenant record in landlord DB
        $tenant = Tenant::create([
            'name' => $this->session->company_name,
            'domain' => $this->session->subdomain . '.myapp.test',
            'data' => [
                'database' => 'tenant_' . $this->session->subdomain,
                'admin_email' => $this->session->email
            ],
            'status' => 'provisioning'
        ]);

        // Step 2: Create tenant database
        DB::statement(
            'CREATE DATABASE `' . 'tenant_' . $this->session->subdomain . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );

        // Step 3: Run tenant migrations
        $tenant->makeCurrent();
        config(['database.connections.tenant.database' => 'tenant_' . $this->session->subdomain]);
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => '/database/migrations/tenant',
            '--force' => true
        ]);

        // Step 4: Seed admin user
        DB::connection('tenant')->table('users')->insert([
            'name' => $this->session->full_name,
            'email' => $this->session->email,
            'password' => Hash::make($this->session->password), // secure hash
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Step 5: Mark tenant as active
        $tenant->update(['status' => 'active']);
    }
}
