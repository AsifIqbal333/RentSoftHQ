<?php

use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\WebsiteController;
use App\Http\Middleware\Authenticated;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::get('/', HomepageController::class)->name('homepage');
Route::post('/contact-us', ContactUsController::class)->name('contact-us');
Route::view('privacy-policy', 'privacy')->name('privacy-policy');
Route::view('terms-condition', 'terms')->name('terms-condition');

Route::middleware(['auth'])->group(function () {
    require __DIR__ . '/admin.php';
    require __DIR__ . '/owner.php';
    require __DIR__ . '/manager.php';
    require __DIR__ . '/user.php';
    require __DIR__ . '/tenant.php';
});
