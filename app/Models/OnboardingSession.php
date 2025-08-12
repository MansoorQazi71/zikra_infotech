<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OnboardingSession extends Model
{
    protected $connection = 'landlord'; // important: stored only in landlord DB
    protected $table = 'onboarding_sessions';

    protected $fillable = [
        'token',
        'full_name',
        'email',
        'password',
        'company_name',
        'subdomain',
        'company_meta',
        'billing_name',
        'billing_address',
        'billing_country',
        'billing_phone',
        'current_step',
        'expires_at',
        'extra',
    ];

    protected $casts = [
        'company_meta' => 'array',
        'extra' => 'array',
        'expires_at' => 'datetime',
    ];

    protected $hidden = [
        'password',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->token)) {
                $model->token = (string) Str::uuid();
            }
        });
    }
}
