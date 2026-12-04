<?php

use App\Http\Controllers\Tenant\BillingController;
use App\Http\Controllers\Tenant\CatalogController;
use App\Http\Controllers\Tenant\CustomerController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\EmployeeController;
use App\Http\Controllers\Tenant\ExpenseController;
use App\Http\Controllers\Tenant\FinanceController;
use App\Http\Controllers\Tenant\InventoryController;
use App\Http\Controllers\Tenant\NotificationController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\ProfileController;
use App\Http\Controllers\Tenant\PurchaseController;
use App\Http\Controllers\Tenant\ReportController;
use App\Http\Controllers\Tenant\ReturnController;
use App\Http\Controllers\Tenant\SaleController;
use App\Http\Controllers\Tenant\SettingsController;
use App\Http\Controllers\Tenant\SupplierController;
use App\Http\Controllers\Tenant\SupportController;
use Illuminate\Support\Facades\Route;

Route::prefix('app')->name('tenant.')->middleware(['auth', 'verified', 'tenant'])->group(function () {
    // Billing, support and account pages remain available when a subscription lapses.
    Route::get('/billing', [BillingController::class, 'index'])->middleware('permission:subscription.manage')->name('billing.index');
    Route::get('/billing/plans', [BillingController::class, 'plans'])->middleware('permission:subscription.manage')->name('billing.plans');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->middleware('permission:subscription.manage')->name('billing.subscribe');
    Route::get('/billing/checkout/{payment}', [BillingController::class, 'checkout'])->middleware('permission:subscription.manage')->name('billing.checkout');
    Route::post('/billing/payment/{payment}/start', [BillingController::class, 'start'])->middleware('permission:subscription.manage')->name('billing.payment.start');
    Route::get('/billing/payment/{payment}/return', [BillingController::class, 'paymentReturn'])->middleware('permission:subscription.manage')->name('billing.payment.return');
    Route::post('/billing/cancel', [BillingController::class, 'cancel'])->middleware('permission:subscription.manage')->name('billing.cancel');
    Route::post('/billing/resume', [BillingController::class, 'resume'])->middleware('permission:subscription.manage')->name('billing.resume');
    Route::get('/billing/invoices', [BillingController::class, 'invoices'])->middleware('permission:subscription.manage')->name('billing.invoices');
    Route::get('/billing/invoices/{invoice}', [BillingController::class, 'invoice'])->middleware('permission:subscription.manage')->name('billing.invoice');
    Route::get('/billing/payments', [BillingController::class, 'payments'])->middleware('permission:subscription.manage')->name('billing.payments');

    Route::get('/support', [SupportController::class, 'index'])->middleware('permission:support.view')->name('support.index');
    Route::get('/support/create', [SupportController::class, 'create'])->middleware('permission:support.create')->name('support.create');
    Route::post('/support', [SupportController::class, 'store'])->middleware('permission:support.create')->name('support.store');
    Route::get('/support/{ticket}', [SupportController::class, 'show'])->middleware('permission:support.view')->name('support.show');
    Route::post('/support/{ticket}/reply', [SupportController::class, 'reply'])->middleware('permission:support.create')->name('support.reply');
    Route::post('/support/{ticket}/close', [SupportController::class, 'close'])->middleware('permission:support.create')->name('support.close');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');

    Route::get('/settings', [SettingsController::class, 'index'])->middleware('permission:settings.manage')->name('settings.index');
    Route::put('/settings/business', [SettingsController::class, 'business'])->middleware('permission:settings.manage')->name('settings.business');
    Route::put('/settings/invoice', [SettingsController::class, 'invoice'])->middleware('permission:settings.manage')->name('settings.invoice');
    Route::put('/settings/notifications', [SettingsController::class, 'notifications'])->middleware('permission:settings.manage')->name('settings.notifications');

    // Everything below requires an active trial/subscription.
    Route::middleware('subscription')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/pos', [SaleController::class, 'pos'])->middleware('permission:sales.create')->name('pos');

        Route::resource('products', ProductController::class)->except('show')->middleware('module:products');
        Route::get('/products/export', [ProductController::class, 'export'])->middleware('permission:products.view')->name('products.export');
        Route::post('/products/import', [ProductController::class, 'import'])->middleware('permission:products.create')->name('products.import');

        Route::prefix('catalog/{type}')->name('catalog.')->whereIn('type', ['categories', 'brands', 'units', 'warehouses', 'customer-groups', 'expense-categories', 'cash-registers'])->group(function () {
            Route::get('/', [CatalogController::class, 'index'])->name('index');
            Route::get('/create', [CatalogController::class, 'create'])->name('create');
            Route::post('/', [CatalogController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [CatalogController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CatalogController::class, 'update'])->name('update');
            Route::delete('/{id}', [CatalogController::class, 'destroy'])->name('destroy');
        });

        Route::resource('customers', CustomerController::class)->except('show')->middleware('module:customers');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:customers.view')->name('customers.show');
        Route::post('/customers/{customer}/payments', [CustomerController::class, 'payment'])->middleware('permission:sales.payment')->name('customers.payment');

        Route::resource('suppliers', SupplierController::class)->except('show')->middleware('module:suppliers');
        Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->middleware('permission:suppliers.view')->name('suppliers.show');

        Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->middleware('module:sales');
        Route::post('/sales/{sale}/payments', [SaleController::class, 'payment'])->middleware('permission:sales.payment')->name('sales.payment');
        Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->middleware('permission:sales.view')->name('sales.invoice');
        Route::get('/sales/{sale}/return', [ReturnController::class, 'saleForm'])->middleware('permission:sales.create')->name('sales.return.form');
        Route::post('/sales/{sale}/return', [ReturnController::class, 'saleStore'])->middleware('permission:sales.create')->name('sales.return.store');

        Route::resource('purchases', PurchaseController::class)->only(['index', 'create', 'store', 'show', 'destroy'])->middleware('module:purchases');
        Route::post('/purchases/{purchase}/payments', [PurchaseController::class, 'payment'])->middleware('permission:purchases.payment')->name('purchases.payment');
        Route::get('/purchases/{purchase}/return', [ReturnController::class, 'purchaseForm'])->middleware('permission:purchases.create')->name('purchases.return.form');
        Route::post('/purchases/{purchase}/return', [ReturnController::class, 'purchaseStore'])->middleware('permission:purchases.create')->name('purchases.return.store');

        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('/', [InventoryController::class, 'index'])->middleware('permission:inventory.view')->name('index');
            Route::get('/movements', [InventoryController::class, 'movements'])->middleware('permission:inventory.view')->name('movements');
            Route::get('/adjust', [InventoryController::class, 'adjustForm'])->middleware('permission:inventory.manage')->name('adjust');
            Route::post('/adjust', [InventoryController::class, 'adjust'])->middleware('permission:inventory.manage')->name('adjust.store');
            Route::get('/transfer', [InventoryController::class, 'transferForm'])->middleware('permission:inventory.manage')->name('transfer');
            Route::post('/transfer', [InventoryController::class, 'transfer'])->middleware('permission:inventory.manage')->name('transfer.store');
        });

        Route::resource('expenses', ExpenseController::class)->except('show')->middleware('module:expenses');

        Route::prefix('finance')->name('finance.')->group(function () {
            Route::get('/', [FinanceController::class, 'index'])->middleware('permission:finance.view')->name('index');
            Route::get('/transactions', [FinanceController::class, 'transactions'])->middleware('permission:finance.view')->name('transactions');
            Route::get('/profit-loss', [FinanceController::class, 'profitLoss'])->middleware('permission:finance.view')->name('profit-loss');
            Route::get('/cash-flow', [FinanceController::class, 'cashFlow'])->middleware('permission:finance.view')->name('cash-flow');
        });

        Route::resource('employees', EmployeeController::class)->except('show')->middleware('module:employees');

        Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
        Route::get('/reports/{type}', [ReportController::class, 'show'])->middleware('permission:reports.view')->whereIn('type', ['sales', 'purchases', 'profit', 'inventory', 'dues'])->name('reports.show');
        Route::get('/reports/{type}/export', [ReportController::class, 'export'])->middleware('permission:reports.view')->whereIn('type', ['sales', 'purchases', 'inventory', 'dues'])->name('reports.export');
    });
});
