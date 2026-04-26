<?php

use App\Http\Controllers\Api\TechnicianApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/technician/login', [TechnicianApiController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('technician')->group(function () {
        Route::get('/tasks', [TechnicianApiController::class, 'tasks']);
        Route::get('/data-sources', [TechnicianApiController::class, 'dataSources']);
        Route::get('/tasks/{service}', [TechnicianApiController::class, 'taskDetail']);
        Route::patch('/tasks/{service}/status', [TechnicianApiController::class, 'updateStatus']);
        Route::post('/tasks/{service}/photos', [TechnicianApiController::class, 'uploadPhotos']);
        Route::get('/history', [TechnicianApiController::class, 'history']);
        Route::post('/logout', [TechnicianApiController::class, 'logout']);
        
        Route::get('/profile', function (Request $request) {
            return $request->user();
        });
    });
});
