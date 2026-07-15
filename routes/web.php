<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceFeeController;
use App\Http\Controllers\Customer\ServiceController as CustomerServiceController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // REDIRECT DASHBOARD BASED ON ROLE
    Route::get('/dashboard', [CustomerServiceController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    // ADMIN ROUTES
    Route::middleware('can:admin-access')->group(function () {
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/teknisi/create', [UserController::class, 'createTeknisi'])->name('admin.users.teknisi.create');
        Route::post('/admin/users/teknisi', [UserController::class, 'storeTeknisi'])->name('admin.users.teknisi.store');
        Route::get('/admin/users/teknisi/{user}/edit', [UserController::class, 'editTeknisi'])->name('admin.users.teknisi.edit');
        Route::put('/admin/users/teknisi/{user}', [UserController::class, 'updateTeknisi'])->name('admin.users.teknisi.update');
        Route::get('/admin/users/kurir/create', [UserController::class, 'createKurir'])->name('admin.users.kurir.create');
        Route::post('/admin/users/kurir', [UserController::class, 'storeKurir'])->name('admin.users.kurir.store');
        Route::get('/admin/users/kurir/{user}/edit', [UserController::class, 'editKurir'])->name('admin.users.kurir.edit');
        Route::put('/admin/users/kurir/{user}', [UserController::class, 'updateKurir'])->name('admin.users.kurir.update');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        
        Route::post('/admin/spareparts/indent/{service}', [SparepartController::class, 'approveIndent'])->name('admin.spareparts.approve_indent');
        Route::resource('/admin/spareparts', SparepartController::class)->names('admin.spareparts');
        Route::resource('/admin/service_fees', ServiceFeeController::class)->names('admin.service_fees');
        Route::get('/admin/services/create/offline', [AdminServiceController::class, 'createOffline'])->name('admin.services.create_offline');
        Route::post('/admin/services/offline', [AdminServiceController::class, 'storeOffline'])->name('admin.services.store_offline');
        Route::post('/admin/services/{service}/verify-dp', [AdminServiceController::class, 'verifyPaymentAwal'])->name('admin.services.verify_dp');
        Route::post('/admin/services/{service}/verify-pelunasan', [AdminServiceController::class, 'verifyPaymentAkhir'])->name('admin.services.verify_pelunasan');
        Route::post('/admin/services/{service}/handover-offline', [AdminServiceController::class, 'handoverOffline'])->name('admin.services.handover_offline');
        Route::resource('/admin/services', AdminServiceController::class)->names('admin.services');
        Route::resource('/admin/warranties', WarrantyController::class)->names('admin.warranties');
        Route::get('/admin/warranty-claims', [\App\Http\Controllers\Admin\WarrantyClaimController::class, 'index'])->name('admin.warranty_claims.index');
        Route::get('/admin/warranty-claims/{warrantyClaim}', [\App\Http\Controllers\Admin\WarrantyClaimController::class, 'show'])->name('admin.warranty_claims.show');
        
        Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::patch('/admin/settings/profile', [SettingController::class, 'updateProfile'])->name('admin.settings.update-profile');
        Route::patch('/admin/settings/password', [SettingController::class, 'updatePassword'])->name('admin.settings.update-password');
        Route::patch('/admin/settings/shop', [SettingController::class, 'updateShop'])->name('admin.settings.update-shop');
        
        Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/admin/reports/generate', [ReportController::class, 'generate'])->name('admin.reports.generate');
        Route::get('/admin/reports/export', [ReportController::class, 'export'])->name('admin.reports.export');
        Route::get('/admin/reports/pdf', [ReportController::class, 'exportPdf'])->name('admin.reports.pdf');
    });
 
    // CUSTOMER ROUTES
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/services', [CustomerServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [CustomerServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [CustomerServiceController::class, 'store'])->name('services.store');
        Route::get('/services/history', [CustomerServiceController::class, 'history'])->name('services.history');
        Route::get('/services/warranty', [CustomerServiceController::class, 'warranty'])->name('services.warranty');
        Route::get('/services/warranty/{service}', [CustomerServiceController::class, 'warrantyDetail'])->name('services.warranty_detail');
        Route::post('/services/warranty/{service}/claim', [CustomerServiceController::class, 'submitWarrantyClaim'])->name('services.warranty.claim');
        Route::get('/services/{service}', [CustomerServiceController::class, 'show'])->name('services.show');
        Route::post('/services/{service}/confirm', [CustomerServiceController::class, 'confirmEstimate'])->name('services.confirm');
        Route::post('/services/{service}/upload-dp', [CustomerServiceController::class, 'uploadProofAwal'])->name('services.upload_dp');
        Route::post('/services/{service}/select-pelunasan', [CustomerServiceController::class, 'selectFinalPayment'])->name('services.select_pelunasan');
        Route::post('/services/{service}/rate', [CustomerServiceController::class, 'rate'])->name('services.rate');
        Route::post('/services/{service}/receive', [CustomerServiceController::class, 'receiveUnit'])->name('services.receive_unit');

        Route::get('/settings', [App\Http\Controllers\Customer\SettingController::class, 'index'])->name('settings.index');
        Route::patch('/settings/profile', [App\Http\Controllers\Customer\SettingController::class, 'updateProfile'])->name('settings.update-profile');
        Route::patch('/settings/password', [App\Http\Controllers\Customer\SettingController::class, 'updatePassword'])->name('settings.update-password');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
