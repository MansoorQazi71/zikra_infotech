<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('domain')->unique(); // can store 'subdomain.myapp.test'
            $table->json('data')->nullable();   // extra config/settings
            $table->string('status')->default('pending'); // pending, active, failed
            $table->timestamps();
        });
    }
};
