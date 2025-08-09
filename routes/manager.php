<?php

use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\LeasePaymentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TenantController;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureUserHasRole::class . ':manager')->prefix('manager')->name('manager.')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

});
