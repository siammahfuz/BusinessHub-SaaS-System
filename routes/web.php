<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/features', [PageController::class, 'features'])->name('features');
Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/terms', [PageController::class, 'legal'])->defaults('slug', 'terms')->name('terms');
Route::get('/privacy', [PageController::class, 'legal'])->defaults('slug', 'privacy')->name('privacy');
Route::get('/refund-policy', [PageController::class, 'legal'])->defaults('slug', 'refund-policy')->name('refund.policy');
Route::get('/cookie-policy', [PageController::class, 'legal'])->defaults('slug', 'cookie-policy')->name('cookie.policy');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:4,1')->name('register.store');
    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/verify-email', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/verify-email/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'send'])
        ->middleware('throttle:3,1')->name('verification.send');

    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::prefix('onboarding')->name('onboarding.')->middleware(['verified', 'tenant'])->group(function () {
        Route::get('/', [OnboardingController::class, 'index'])->name('index');
        Route::post('/step', [OnboardingController::class, 'store'])->name('store');
        Route::post('/complete', [OnboardingController::class, 'complete'])->name('complete');
    });
});

Route::post('/webhooks/payments/{gateway}', PaymentWebhookController::class)
    ->name('webhooks.payment');

require __DIR__.'/tenant.php';
require __DIR__.'/admin.php';
