<?php

use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\LeasePaymentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RepairRequestController;
use App\Http\Controllers\TenantController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureUserHasRole::class . ':admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::resource('plans', PlanController::class);
    Route::view('property-owners', 'admin.property-owners')->name('property-owners');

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

    // repair requests
    Route::patch('repairs/{repair}/status', [RepairRequestController::class, 'updateStatus'])->name('repairs.updateStatus');
    Route::resource('repairs', RepairRequestController::class)->only(['index', 'show']);

    // contact-us-queries
    Route::get('contact-us-queries', [ContactUsController::class, 'index'])->name('contact-us-queries.index');
    Route::get('contact-us-queries/{query}', [ContactUsController::class, 'show'])->name('contact-us-queries.show');

});
