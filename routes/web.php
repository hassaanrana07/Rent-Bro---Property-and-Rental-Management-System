<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CMSController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Accessible by Everyone - Moderate Rate Limits)
|--------------------------------------------------------------------------
*/
Route::middleware('throttle:public')->controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/properties', 'properties')->name('properties');
    Route::get('/properties/{id}', 'propertyDetails')->name('properties.show');
    Route::post('/properties/{id}/inquiry', 'propertyInquiry')->name('properties.inquiry')->middleware('throttle:public-forms');

    Route::post('/contact/submit', 'submitContact')->name('contact.submit')->middleware('throttle:public-forms');
    Route::post('/newsletter/subscribe', 'subscribeNewsletter')->name('newsletter.subscribe')->middleware('throttle:public-forms');

    Route::get('/help', 'help')->name('help');
    Route::get('/privacy', 'privacy')->name('privacy');
    Route::get('/privacy-policy', 'privacy')->name('privacy.policy');
    Route::get('/terms', 'terms')->name('terms');
    Route::get('/terms-and-conditions', 'terms')->name('terms.conditions');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/security', 'security')->name('security');
});

/*
|--------------------------------------------------------------------------
| User Auth Routes (Strict Limits + Exponential Backoff)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('throttle:public');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle.auth');

    Route::get('/signup', [RegisterController::class, 'showRegistrationForm'])->name('register')->middleware('throttle:public');
    Route::post('/signup', [RegisterController::class, 'register'])->name('register.submit')->middleware('throttle.auth');

    Route::get('/password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request')->middleware('throttle:public');
    Route::post('/password/send-pin', [ForgotPasswordController::class, 'sendResetPin'])->name('password.send-pin')->middleware('throttle.auth');
    Route::get('/password/verify-pin', [ForgotPasswordController::class, 'showPinForm'])->name('password.verify-pin')->middleware('throttle:public');
    Route::post('/password/verify-pin', [ForgotPasswordController::class, 'verifyPin'])->name('password.verify-pin.submit')->middleware('throttle.auth');
    Route::post('/password/reset', [ForgotPasswordController::class, 'reset'])->name('password.update')->middleware('throttle.auth');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| User Dashboard Routes (Looser Authenticated Limits)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'redirect.admin', 'throttle:authenticated'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [UserController::class, 'update'])->name('profile.update');
    Route::get('/profile/download-summary', [UserController::class, 'downloadSummary'])->name('profile.summary');
    Route::post('/properties/{id}/purchase', [PageController::class, 'purchaseProperty'])->name('properties.purchase');
});

/*
|--------------------------------------------------------------------------
| Admin Auth Routes (Strict Limits + Exponential Backoff)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login')->middleware('throttle:public');
        Route::post('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login'])->middleware('throttle.auth');

        Route::get('/password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request')->middleware('throttle:public');
        Route::post('/password/send-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'sendResetPin'])->name('password.send-pin')->middleware('throttle.auth');
        Route::get('/password/verify-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showPinForm'])->name('password.verify-pin')->middleware('throttle:public');
        Route::post('/password/verify-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'verifyPin'])->name('password.verify-pin.submit')->middleware('throttle.auth');
        Route::post('/password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'reset'])->name('password.update')->middleware('throttle.auth');
    });

    Route::post('/logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Looser Authenticated Limits)
|--------------------------------------------------------------------------
*/
Route::middleware(['admin', 'throttle:authenticated'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('team', TeamController::class);
    Route::get('users', fn () => redirect()->route('admin.team.index'))->name('users.index');
    Route::resource('users', TeamController::class)->except(['index']);

    Route::resource('properties', PropertyController::class);
    Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    Route::resource('sales', SaleController::class);
    Route::get('payments/receipts/bulk', [PaymentController::class, 'bulkReceipts'])->name('payments.bulk-receipts');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::resource('payments', PaymentController::class);
    Route::resource('expenses', ExpenseController::class);

    // Reports Hub & Exports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/sales-revenue', [ReportController::class, 'salesRevenue'])->name('reports.sales-revenue');
    Route::get('reports/properties/export', [ReportController::class, 'exportProperties'])->name('reports.properties.export');
    Route::get('reports/export-properties', [ReportController::class, 'exportProperties'])->name('reports.export-properties');
    Route::get('reports/sales/export', [ReportController::class, 'exportSales'])->name('reports.sales.export');
    Route::get('reports/export-sales', [ReportController::class, 'exportSales'])->name('reports.export-sales');
    Route::get('reports/payments/export', [ReportController::class, 'exportPayments'])->name('reports.payments.export');
    Route::get('reports/export-payments', [ReportController::class, 'exportPayments'])->name('reports.export-payments');

    // Audit Trail
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('audit-logs/export', [AuditLogController::class, 'export'])->name('audit-logs.export');

    // Secure Document Downloads
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('/cms', [CMSController::class, 'index'])->name('cms.index');
    Route::get('/cms/section/{section}/edit', [CMSController::class, 'editSection'])->name('cms.edit_section');
    Route::put('/cms/section/{section}', [CMSController::class, 'updateSection'])->name('cms.update_section');

    Route::post('/cms/section/{section}/block', [CMSController::class, 'createBlock'])->name('cms.create_block');
    Route::get('/cms/block/{block}/edit', [CMSController::class, 'editBlock'])->name('cms.edit_block');
    Route::put('/cms/block/{block}', [CMSController::class, 'updateBlock'])->name('cms.update_block');
    Route::delete('/cms/block/{block}', [CMSController::class, 'deleteBlock'])->name('cms.delete_block');
    Route::post('/cms/section/{section}/reorder', [CMSController::class, 'reorderBlocks'])->name('cms.reorder_blocks');

    Route::get('/cms/preview/{page}', [CMSController::class, 'preview'])->name('cms.preview');

    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{id}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::put('/inquiries/{id}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.update_status');
    Route::delete('/inquiries/{id}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

    Route::resource('newsletter', NewsletterController::class)->only(['index', 'destroy']);
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);

    // Legacy redirects for pruned modules
    Route::redirect('units', '/admin/properties');
    Route::redirect('tenants', '/admin/properties');
    Route::redirect('leases', '/admin/properties');
    Route::redirect('maintenance', '/admin/properties');

    Route::get('/settings', [CMSController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [CMSController::class, 'updateSettings'])->name('settings.update');
});
