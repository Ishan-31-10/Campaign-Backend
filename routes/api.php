<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminExportController;

Route::get('/whoami-test', function () {
    return response()->json(['ok' => true]);
});
Route::get('/role-test', function() {
    return response()->json(['ok' => true]);
})->middleware('role:sales');



// Auth routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

// Routes that require authentication
Route::middleware('auth:sanctum')->group(function () {

    // Campaign routes (sales & admin)
    Route::middleware('role:sales,admin')->group(function () {
        Route::post('/campaigns', [CampaignController::class, 'store']);
        Route::post('/campaigns/{id}/share', [CampaignController::class, 'share']);
    });
    Route::get('/campaigns/{id}', [CampaignController::class, 'show']); // any authenticated user can view

    // Notification routes (delivery & admin)
    Route::middleware('role:delivery,admin')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{id}/action', [NotificationController::class, 'act']);
    });

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/exports', [AdminExportController::class, 'export']);
    });

});
