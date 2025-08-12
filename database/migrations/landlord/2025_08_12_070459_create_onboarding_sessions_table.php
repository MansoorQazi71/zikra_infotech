<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOnboardingSessionsTable extends Migration
{
    /**
     * Use the landlord connection explicitly.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('landlord')->create('onboarding_sessions', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique(); // resume token for secure continuation URLs
            $table->string('full_name');
            $table->string('email')->index(); // uniqueness enforced at app level
            $table->string('password')->nullable(); // hashed password
            $table->string('company_name')->nullable();
            $table->string('subdomain')->nullable()->index();
            $table->json('company_meta')->nullable();
            $table->string('billing_name')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('billing_phone')->nullable();
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->timestamp('expires_at')->nullable();
            $table->json('extra')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::connection('landlord')->dropIfExists('onboarding_sessions');
    }
}
