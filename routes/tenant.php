<?php

use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\LeaseController;
use App\Http\Controllers\Tenant\LeasePaymentController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\PropertyController;
use App\Http\Controllers\Tenant\RepairRequestController;
use App\Http\Controllers\Tenant\StripeCheckoutController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureUserHasRole::class . ':tenant')->prefix('tenant')->name('tenant.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('properties', PropertyController::class)->name('properties.index');

    // leases
    Route::get('leases/{lease}/payment', [LeasePaymentController::class, 'index'])->name('leases.payment');
    Route::post('leases/{lease}/payment', [LeasePaymentController::class, 'store'])->name('leases.payment');
    Route::resource('leases', LeaseController::class)->only(['index', 'show']);

    // stripe checkout routes
    Route::get('stripe/checkout/success', [StripeCheckoutController::class, 'success'])->name('stripe.checkout.success');
    Route::get('stripe/checkout/cancel', [StripeCheckoutController::class, 'cancel'])->name('stripe.checkout.cancel');

    // payments
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/paid', [PaymentController::class, 'paid'])->name('payments.paid');
    Route::get('payments/partial', [PaymentController::class, 'partial'])->name('payments.partial');
    Route::get('payments/due', [PaymentController::class, 'due'])->name('payments.due');
    Route::get('payments/past-due', [PaymentController::class, 'pastDue'])->name('payments.past-due');

    // repair requests
    Route::resource('repairs', RepairRequestController::class);

});
