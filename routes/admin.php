<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'platform'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/workspace/exit', [TenantController::class, 'exitWorkspace'])->name('workspace.exit');

    Route::get('/tenants', [TenantController::class, 'index'])->middleware('permission:platform.tenants.view')->name('tenants.index');
    Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->middleware('permission:platform.tenants.view')->name('tenants.show');
    Route::get('/tenants/{tenant}/edit', [TenantController::class, 'edit'])->middleware('permission:platform.tenants.manage')->name('tenants.edit');
    Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->middleware('permission:platform.tenants.manage')->name('tenants.update');
    Route::post('/tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->middleware('permission:platform.tenants.manage')->name('tenants.suspend');
    Route::post('/tenants/{tenant}/activate', [TenantController::class, 'activate'])->middleware('permission:platform.tenants.manage')->name('tenants.activate');
    Route::post('/tenants/{tenant}/extend', [TenantController::class, 'extend'])->middleware('permission:platform.subscriptions.manage')->name('tenants.extend');
    Route::post('/tenants/{tenant}/change-plan', [TenantController::class, 'changePlan'])->middleware('permission:platform.subscriptions.manage')->name('tenants.change-plan');
    Route::post('/tenants/{tenant}/workspace', [TenantController::class, 'workspace'])->middleware('permission:platform.tenants.view')->name('tenants.workspace');

    Route::get('/users', [UserController::class, 'index'])->middleware('permission:platform.users.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:platform.users.manage')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:platform.users.manage')->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:platform.users.manage')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:platform.users.manage')->name('users.update');
    Route::post('/users/{user}/status', [UserController::class, 'status'])->middleware('permission:platform.users.manage')->name('users.status');

    Route::get('/plans', [PlanController::class, 'index'])->middleware('permission:platform.plans.manage')->name('plans.index');
    Route::get('/plans/create', [PlanController::class, 'create'])->middleware('permission:platform.plans.manage')->name('plans.create');
    Route::post('/plans', [PlanController::class, 'store'])->middleware('permission:platform.plans.manage')->name('plans.store');
    Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->middleware('permission:platform.plans.manage')->name('plans.edit');
    Route::put('/plans/{plan}', [PlanController::class, 'update'])->middleware('permission:platform.plans.manage')->name('plans.update');
    Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->middleware('permission:platform.plans.manage')->name('plans.destroy');

    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->middleware('permission:platform.subscriptions.view')->name('subscriptions.index');
    Route::get('/subscriptions/{subscription}', [SubscriptionController::class, 'show'])->middleware('permission:platform.subscriptions.view')->name('subscriptions.show');
    Route::post('/subscriptions/{subscription}/extend', [SubscriptionController::class, 'extend'])->middleware('permission:platform.subscriptions.manage')->name('subscriptions.extend');
    Route::post('/subscriptions/{subscription}/cancel', [SubscriptionController::class, 'cancel'])->middleware('permission:platform.subscriptions.manage')->name('subscriptions.cancel');

    Route::get('/payments', [PaymentController::class, 'index'])->middleware('permission:platform.billing.view')->name('payments.index');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->middleware('permission:platform.billing.view')->name('payments.show');
    Route::post('/payments/{payment}/approve', [PaymentController::class, 'approve'])->middleware('permission:platform.billing.manage')->name('payments.approve');
    Route::post('/payments/{payment}/reject', [PaymentController::class, 'reject'])->middleware('permission:platform.billing.manage')->name('payments.reject');
    Route::post('/payments/{payment}/refund', [PaymentController::class, 'refund'])->middleware('permission:platform.billing.manage')->name('payments.refund');

    Route::get('/invoices', [InvoiceController::class, 'index'])->middleware('permission:platform.billing.view')->name('invoices.index');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->middleware('permission:platform.billing.view')->name('invoices.show');

    Route::get('/coupons', [CouponController::class, 'index'])->middleware('permission:platform.coupons.manage')->name('coupons.index');
    Route::get('/coupons/create', [CouponController::class, 'create'])->middleware('permission:platform.coupons.manage')->name('coupons.create');
    Route::post('/coupons', [CouponController::class, 'store'])->middleware('permission:platform.coupons.manage')->name('coupons.store');
    Route::get('/coupons/{coupon}/edit', [CouponController::class, 'edit'])->middleware('permission:platform.coupons.manage')->name('coupons.edit');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->middleware('permission:platform.coupons.manage')->name('coupons.update');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->middleware('permission:platform.coupons.manage')->name('coupons.destroy');

    Route::get('/support', [SupportController::class, 'index'])->middleware('permission:platform.support.manage')->name('support.index');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->middleware('permission:platform.support.manage')->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->middleware('permission:platform.support.manage')->name('support.reply');
    Route::post('/support/{ticket}/status', [SupportController::class, 'status'])->middleware('permission:platform.support.manage')->name('support.status');

    Route::resource('announcements', AnnouncementController::class)->except('show')->middleware('permission:platform.announcements.manage');

    Route::prefix('content/{type}')->name('content.')->whereIn('type', ['pages', 'posts', 'faqs', 'testimonials'])->group(function () {
        Route::get('/', [ContentController::class, 'index'])->middleware('permission:platform.cms.manage')->name('index');
        Route::get('/create', [ContentController::class, 'create'])->middleware('permission:platform.cms.manage')->name('create');
        Route::post('/', [ContentController::class, 'store'])->middleware('permission:platform.cms.manage')->name('store');
        Route::get('/{id}/edit', [ContentController::class, 'edit'])->middleware('permission:platform.cms.manage')->name('edit');
        Route::put('/{id}', [ContentController::class, 'update'])->middleware('permission:platform.cms.manage')->name('update');
        Route::delete('/{id}', [ContentController::class, 'destroy'])->middleware('permission:platform.cms.manage')->name('destroy');
    });

    Route::get('/email-templates', [EmailTemplateController::class, 'index'])->middleware('permission:platform.settings.manage')->name('email-templates.index');
    Route::get('/email-templates/{emailTemplate}/edit', [EmailTemplateController::class, 'edit'])->middleware('permission:platform.settings.manage')->name('email-templates.edit');
    Route::put('/email-templates/{emailTemplate}', [EmailTemplateController::class, 'update'])->middleware('permission:platform.settings.manage')->name('email-templates.update');

    Route::get('/settings', [SettingController::class, 'index'])->middleware('permission:platform.settings.manage')->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->middleware('permission:platform.settings.manage')->name('settings.update');

    Route::get('/messages', [ContactController::class, 'index'])->middleware('permission:platform.support.manage')->name('messages.index');
    Route::get('/messages/{message}', [ContactController::class, 'show'])->middleware('permission:platform.support.manage')->name('messages.show');
    Route::post('/messages/{message}/read', [ContactController::class, 'read'])->middleware('permission:platform.support.manage')->name('messages.read');
    Route::delete('/messages/{message}', [ContactController::class, 'destroy'])->middleware('permission:platform.support.manage')->name('messages.destroy');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:platform.audit.view')->name('activity.index');
    Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:platform.reports.view')->name('reports.index');
});
