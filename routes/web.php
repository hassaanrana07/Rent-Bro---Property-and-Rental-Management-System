<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Hidden from Admins)
|--------------------------------------------------------------------------
*/
Route::middleware(['redirect.admin'])->group(function () {
    Route::controller(App\Http\Controllers\PageController::class)->group(function () {
        Route::get('/', 'home')->name('home');
        Route::get('/about', 'about')->name('about');
        Route::get('/services', 'services')->name('services');
        Route::get('/contact', 'contact')->name('contact');
        Route::get('/properties', 'properties')->name('properties');
        Route::get('/properties/{id}', 'propertyDetails')->name('properties.show');
        Route::post('/properties/{id}/inquiry', 'propertyInquiry')->name('properties.inquiry');

        Route::post('/contact/submit', 'submitContact')->name('contact.submit');
        Route::post('/newsletter/subscribe', 'subscribeNewsletter')->name('newsletter.subscribe');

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
    | User Auth Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('guest:web')->group(function () {
        Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);

        Route::get('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.submit');

        Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/password/send-pin', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetPin'])->name('password.send-pin');
        Route::get('/password/verify-pin', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showPinForm'])->name('password.verify-pin');
        Route::post('/password/verify-pin', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifyPin'])->name('password.verify-pin.submit');
        Route::post('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'reset'])->name('password.update');
    });
});

Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| User Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'redirect.admin'])->prefix('user')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [App\Http\Controllers\UserController::class, 'update'])->name('profile.update');
    Route::get('/profile/download-summary', [App\Http\Controllers\UserController::class, 'downloadSummary'])->name('profile.summary');
    Route::post('/properties/{id}/purchase', [App\Http\Controllers\PageController::class, 'purchaseProperty'])->name('properties.purchase');
});

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login']);

        Route::get('/password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('/password/send-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'sendResetPin'])->name('password.send-pin');
        Route::get('/password/verify-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showPinForm'])->name('password.verify-pin');
        Route::post('/password/verify-pin', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'verifyPin'])->name('password.verify-pin.submit');
        Route::post('/password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'reset'])->name('password.update');
    });

    Route::post('/logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('properties', App\Http\Controllers\Admin\PropertyController::class);
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::resource('units', App\Http\Controllers\Admin\UnitController::class);
    Route::resource('tenants', App\Http\Controllers\Admin\TenantController::class);
    Route::resource('leases', App\Http\Controllers\Admin\LeaseController::class);
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
    Route::resource('maintenance', App\Http\Controllers\Admin\MaintenanceController::class);

    Route::get('/cms', [App\Http\Controllers\Admin\CMSController::class, 'index'])->name('cms.index');
    Route::get('/cms/section/{section}/edit', [App\Http\Controllers\Admin\CMSController::class, 'editSection'])->name('cms.edit_section');
    Route::put('/cms/section/{section}', [App\Http\Controllers\Admin\CMSController::class, 'updateSection'])->name('cms.update_section');

    Route::post('/cms/section/{section}/block', [App\Http\Controllers\Admin\CMSController::class, 'createBlock'])->name('cms.create_block');
    Route::get('/cms/block/{block}/edit', [App\Http\Controllers\Admin\CMSController::class, 'editBlock'])->name('cms.edit_block');
    Route::put('/cms/block/{block}', [App\Http\Controllers\Admin\CMSController::class, 'updateBlock'])->name('cms.update_block');
    Route::delete('/cms/block/{block}', [App\Http\Controllers\Admin\CMSController::class, 'deleteBlock'])->name('cms.delete_block');
    Route::post('/cms/section/{section}/reorder', [App\Http\Controllers\Admin\CMSController::class, 'reorderBlocks'])->name('cms.reorder_blocks');

    Route::get('/cms/preview/{page}', [App\Http\Controllers\Admin\CMSController::class, 'preview'])->name('cms.preview');

    Route::get('/inquiries', [App\Http\Controllers\Admin\InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{id}', [App\Http\Controllers\Admin\InquiryController::class, 'show'])->name('inquiries.show');
    Route::put('/inquiries/{id}/status', [App\Http\Controllers\Admin\InquiryController::class, 'updateStatus'])->name('inquiries.update_status');
    Route::delete('/inquiries/{id}', [App\Http\Controllers\Admin\InquiryController::class, 'destroy'])->name('inquiries.destroy');

    Route::resource('newsletter', App\Http\Controllers\Admin\NewsletterController::class)->only(['index', 'destroy']);
    Route::resource('messages', App\Http\Controllers\Admin\ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);

    Route::get('/settings', [App\Http\Controllers\Admin\CMSController::class, 'settings'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\CMSController::class, 'updateSettings'])->name('settings.update');
});
