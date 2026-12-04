<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TherapistController;
use App\Http\Controllers\SessionTypeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SubscriptionFreezeController;
use App\Http\Controllers\SubscriptionRefundController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CashboxController;
use App\Http\Controllers\TherapistCommissionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CallController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // الصفحة الرئيسية والملف الشخصي
    Route::get('/', function () {
        return view('welcome');
    })->name('welcome');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // الاشتراكات
    Route::resource('subscriptions', SubscriptionController::class)
        ->middlewareFor(['index', 'show'], 'permission:subscriptions.view')
        ->middlewareFor(['create', 'store'], 'permission:subscriptions.create')
        ->middlewareFor(['edit', 'update'], 'permission:subscriptions.edit')
        ->middlewareFor('destroy', 'permission:subscriptions.delete');

    // تجميد الاشتراكات
    Route::get(
        'subscriptions/{subscription}/freezes/create',
        [SubscriptionFreezeController::class, 'create']
    )->middleware('permission:subscriptions.freeze')
        ->name('subscription-freezes.create');

    Route::post(
        'subscriptions/{subscription}/freezes',
        [SubscriptionFreezeController::class, 'store']
    )->middleware('permission:subscriptions.freeze')
        ->name('subscription-freezes.store');

    Route::delete(
        'subscription-freezes/{freeze}',
        [SubscriptionFreezeController::class, 'destroy']
    )->middleware('permission:subscriptions.unfreeze')
        ->name('subscription-freezes.destroy');

    // استرجاع الاشتراكات
    Route::post(
        'subscriptions/{subscription}/refunds',
        [SubscriptionRefundController::class, 'store']
    )->middleware('permission:subscriptions.refund')
        ->name('subscription-refunds.store');

    Route::delete(
        'subscription-refunds/{refund}',
        [SubscriptionRefundController::class, 'destroy']
    )->middleware('permission:subscriptions.refund')
        ->name('subscription-refunds.destroy');

    // المرضى
    Route::resource('patients', PatientController::class)
        ->middlewareFor(['index', 'show'], 'permission:patients.view')
        ->middlewareFor(['create', 'store'], 'permission:patients.create')
        ->middlewareFor(['edit', 'update'], 'permission:patients.edit')
        ->middlewareFor('destroy', 'permission:patients.delete');

    // المواعيد

    // سجل المواعيد
    Route::get('/appointments/history', [AppointmentController::class, 'history'])
        ->middleware('permission:appointments.history.view')
        ->name('appointments.history');

    Route::resource('appointments', AppointmentController::class)
        ->middlewareFor(['index', 'show'], 'permission:appointments.view')
        ->middlewareFor(['create', 'store'], 'permission:appointments.create')
        ->middlewareFor(['edit', 'update'], 'permission:appointments.edit')
        ->middlewareFor('destroy', 'permission:appointments.delete');

    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])
        ->middleware('permission:appointments.complete')
        ->name('appointments.complete');

    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
        ->middleware('permission:appointments.cancel')
        ->name('appointments.cancel');

    // المنتجات
    Route::resource('products', ProductController::class)
        ->middlewareFor(['index', 'show'], 'permission:products.view')
        ->middlewareFor(['create', 'store'], 'permission:products.create')
        ->middlewareFor(['edit', 'update'], 'permission:products.edit')
        ->middlewareFor('destroy', 'permission:products.delete');

    // نواقص المنتجات
    Route::get('/products-shortages', [ProductController::class, 'shortages'])
        ->middleware('permission:products.shortages.view')
        ->name('products.shortages');

    Route::get('/products-shortages/preview', [ProductController::class, 'shortagesPreview'])
        ->middleware('permission:products.shortages.view')
        ->name('products.shortages.preview');

    Route::get('/products-shortages/pdf', [ProductController::class, 'shortagesPdf'])
        ->middleware('permission:products.shortages.pdf')
        ->name('products.shortages.pdf');

    // المكالمات
    Route::resource('calls', CallController::class)
        ->except(['show'])
        ->middlewareFor('index', 'permission:calls.view')
        ->middlewareFor(['create', 'store'], 'permission:calls.create')
        ->middlewareFor(['edit', 'update'], 'permission:calls.edit')
        ->middlewareFor('destroy', 'permission:calls.delete');

    // التقارير
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('permission:reports.view')
        ->name('reports.index');

    // الأخصائيون
    Route::resource('therapists', TherapistController::class)
        ->middlewareFor(['index', 'show'], 'permission:therapists.view')
        ->middlewareFor(['create', 'store'], 'permission:therapists.create')
        ->middlewareFor(['edit', 'update'], 'permission:therapists.edit')
        ->middlewareFor('destroy', 'permission:therapists.delete');

    // أنواع الجلسات
    Route::resource('session-types', SessionTypeController::class)
        ->middlewareFor(['index', 'show'], 'permission:session-types.view')
        ->middlewareFor(['create', 'store'], 'permission:session-types.create')
        ->middlewareFor(['edit', 'update'], 'permission:session-types.edit')
        ->middlewareFor('destroy', 'permission:session-types.delete');

    // الخزنة
    Route::get('/cashbox', [CashboxController::class, 'index'])
        ->middleware('permission:cashbox.view')
        ->name('cashbox.index');

    // عمولات الأخصائيين
    Route::get('/therapist-commissions', [TherapistCommissionController::class, 'index'])
        ->middleware('permission:therapist-commissions.view')
        ->name('therapist-commissions.index');

    Route::post('/therapist-commissions/{therapist}/payouts', [TherapistCommissionController::class, 'store'])
        ->middleware('permission:therapist-commissions.payout')
        ->name('therapist-commissions.store');

    // الإشعارات
    Route::delete('/notifications', [NotificationController::class, 'destroy'])
        ->middleware('permission:notifications.delete')
        ->name('notifications.destroy');

    // المصروفات
    Route::resource('expenses', ExpenseController::class)
        ->middlewareFor(['index', 'show'], 'permission:expenses.view')
        ->middlewareFor(['create', 'store'], 'permission:expenses.create')
        ->middlewareFor(['edit', 'update'], 'permission:expenses.edit')
        ->middlewareFor('destroy', 'permission:expenses.delete');

    // الباقات
    Route::resource('packages', PackageController::class)
        ->middlewareFor(['index', 'show'], 'permission:packages.view')
        ->middlewareFor(['create', 'store'], 'permission:packages.create')
        ->middlewareFor(['edit', 'update'], 'permission:packages.edit')
        ->middlewareFor('destroy', 'permission:packages.delete');

    // المدفوعات
    Route::prefix('payments')->name('payments.')->group(function () {

        Route::get('/create', [PaymentController::class, 'create'])
            ->middleware('permission:payments.create')
            ->name('create');

        Route::get('/patient/{patient}/subscriptions', [PaymentController::class, 'subscriptions'])
            ->middleware('permission:payments.create')
            ->name('subscriptions');

        Route::get('/subscription/{subscription}/installments', [PaymentController::class, 'installments'])
            ->middleware('permission:payments.create')
            ->name('installments');

        Route::post('/', [PaymentController::class, 'store'])
            ->middleware('permission:payments.create')
            ->name('store');

        Route::get('/', [PaymentController::class, 'index'])
            ->middleware('permission:payments.view')
            ->name('index');
    });

    // إدارة الأدوار
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:roles.view')
        ->name('roles.index');

    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:roles.create')
        ->name('roles.store');

    Route::put('/roles/{role}/permissions', [RoleController::class, 'updatePermissions'])
        ->middleware('permission:roles.permissions')
        ->name('roles.updatePermissions');

    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:roles.delete')
        ->name('roles.destroy');

    // إدارة المستخدمين
    Route::get('/users', [UserRoleController::class, 'index'])
        ->middleware('permission:users.view')
        ->name('users.index');

    Route::put('/users/{user}/role', [UserRoleController::class, 'updateRole'])
        ->middleware('permission:users.assign-role')
        ->name('users.updateRole');

    // مسارات البحث والـ AJAX
    Route::get('/api/patients/search', [PatientController::class, 'search'])
        ->middleware('permission:patients.view')
        ->name('patients.search');

    Route::get('/api/packages/search', [PackageController::class, 'search'])
        ->middleware('permission:packages.view')
        ->name('packages.search');

    Route::get('/packages/{package}/details', [PackageController::class, 'details'])
        ->middleware('permission:packages.view')
        ->name('packages.details');

    Route::get('/api/session-types/search', [SessionTypeController::class, 'search'])
        ->middleware('permission:session-types.view');

    Route::get('/api/products/search', [ProductController::class, 'search'])
        ->middleware('permission:products.view')
        ->name('api.products.search');
});

require __DIR__ . '/auth.php';