<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\WarrantyController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

Route::resource('/admin/spareparts', SparepartController::class)->names('admin.spareparts');

Route::resource('/admin/services', ServiceController::class)->names('admin.services');

Route::resource('/admin/warranties', WarrantyController::class)->names('admin.warranties');

Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
Route::put('/admin/settings/profile', [SettingController::class, 'updateProfile'])->name('admin.settings.profile');
Route::put('/admin/settings/password', [SettingController::class, 'updatePassword'])->name('admin.settings.password');

Route::get('/admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');
Route::get('/admin/reports/generate', [ReportController::class, 'generate'])->name('admin.reports.generate');
Route::get('/admin/reports/export', [ReportController::class, 'export'])->name('admin.reports.export');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
