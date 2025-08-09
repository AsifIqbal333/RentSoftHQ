<?php

use App\Http\Controllers\Owner\CheckoutController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\LeasePaymentController;
use App\Http\Controllers\RepairRequestController;
use App\Http\Controllers\Owner\SubscriptionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\Owner\SettingController;
use App\Http\Controllers\TenantController;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\HasValidSubscription;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureUserHasRole::class . ':owner')->prefix('owner')->name('owner.')->group(function () {
    // subscription routes
    Route::get('subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::post('subscription', [SubscriptionController::class, 'store'])->name('subscription.store');
    Route::post('subscription/resume', [SubscriptionController::class, 'resume'])->name('subscription.resume');
    Route::post('subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
    Route::get('checkout/success', [CheckoutController::class, 'success'])->name('checkout-success');
    Route::get('checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout-cancel');

    Route::middleware(HasValidSubscription::class)->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        // properties
        Route::resource('properties', PropertyController::class);

        // tenants
        Route::resource('tenants', TenantController::class);

        // leases
        Route::get('leases/{lease}/payment', [LeasePaymentController::class, 'index'])->name('leases.payment');
        Route::post('leases/{lease}/payment', [LeasePaymentController::class, 'store'])->name('leases.payment');
        Route::resource('leases', LeaseController::class);

        // payments
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/paid', [PaymentController::class, 'paid'])->name('payments.paid');
        Route::get('payments/partial', [PaymentController::class, 'partial'])->name('payments.partial');
        Route::get('payments/due', [PaymentController::class, 'due'])->name('payments.due');
        Route::get('payments/past-due', [PaymentController::class, 'pastDue'])->name('payments.past-due');

        // settings
        Route::resource('settings', SettingController::class)->only(['index', 'store']);

        // repair requests
        Route::patch('repairs/{repair}/status', [RepairRequestController::class, 'updateStatus'])->name('repairs.updateStatus');
        Route::resource('repairs', RepairRequestController::class)->only(['index', 'show']);
    });
});
