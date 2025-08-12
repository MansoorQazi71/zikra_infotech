<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Onboarding\AccountInfoController;
use App\Http\Controllers\Onboarding\PasswordSetupController;
use App\Http\Controllers\Onboarding\CompanyDetailsController;
use App\Http\Controllers\Onboarding\BillingInfoController;
use App\Http\Controllers\Onboarding\ConfirmationController;

Route::get('/', function () {
    return view('welcome');
});

/**
 * @return \App\Models\Tenant|null
 */
// function tenant(?string $key = null) {
//     return null; // For IDE autocomplete only
// }

Route::middleware(['web', 'tenant'])->group(function () {
    Route::get('/', function () {
        return 'Welcome to ' . tenant('id') . '!';
    });
});



Route::prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('step-1', [AccountInfoController::class, 'show'])->name('step1.show');
    Route::post('step-1', [AccountInfoController::class, 'store'])->name('step1.store');
    Route::get('step-2', [PasswordSetupController::class, 'show'])->name('step2.show');
    Route::post('step-2', [PasswordSetupController::class, 'store'])->name('step2.store');



    Route::get('step-3', [CompanyDetailsController::class, 'show'])->name('step3.show');
    Route::post('step-3', [CompanyDetailsController::class, 'store'])->name('step3.store');



    Route::get('step-4', [BillingInfoController::class, 'show'])->name('step4.show');
    Route::post('step-4', [BillingInfoController::class, 'store'])->name('step4.store');



    Route::get('step-5', [ConfirmationController::class, 'show'])->name('step5.show');
    Route::post('step-5', [ConfirmationController::class, 'store'])->name('step5.store');
});
