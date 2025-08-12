<?php

use Illuminate\Support\Facades\Route;
use Spatie\Multitenancy\Http\Middleware\InitializeTenancyBySubdomain;
use Spatie\Multitenancy\Http\Middleware\NeedsTenant;
use Spatie\Multitenancy\Http\Middleware\EnsureValidTenantSession;

Route::middleware([
    'web',
    NeedsTenant::class,
    EnsureValidTenantSession::class,
])->group(function () {
    Route::get('/', function () {
        return 'Welcome to ' . tenant('name') . ' tenant!';
    })->name('tenant.welcome');
});