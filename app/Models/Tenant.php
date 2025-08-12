<?php

namespace App\Models;

use Spatie\Multitenancy\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant
{
    // ensure tenant metadata stays in landlord DB
    protected $connection = 'landlord';

    protected $fillable = [
        'id',
        'name',
        'domain',  // or 'subdomain' depending on your migration
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}
