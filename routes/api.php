<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\Admin\AdminController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// cần token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('profiles', ProfileController::class);
    // Settings
    Route::get('/settings',                        [SettingController::class, 'index']);
    Route::patch('/settings/quality',              [SettingController::class, 'updateQuality']);
 
    // Offline content
    Route::get('/settings/offline',                [SettingController::class, 'offlineContent']);
    Route::delete('/settings/offline',             [SettingController::class, 'clearAllOffline']);
    Route::delete('/settings/offline/{id}',        [SettingController::class, 'removeOfflineContent']);

    // Danh sách & chi tiết
    Route::get('/contents',          [ContentController::class, 'index']);
    Route::get('/contents/my-list',  [ContentController::class, 'myList']);
    Route::get('/contents/{id}',     [ContentController::class, 'show']);
 
    // Tương tác
    Route::post('/contents/{id}/list',     [ContentController::class, 'toggleList']);
    Route::post('/contents/{id}/like',     [ContentController::class, 'toggleLike']);
    Route::post('/contents/{id}/download', [ContentController::class, 'download']);
});

Route::prefix('admin')->name('admin.')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
 
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
 
    // Content management
    Route::get('/content',          [AdminController::class, 'indexContent']);
    Route::post('/content',         [AdminController::class, 'storeContent']);
    Route::delete('/content/{id}',  [AdminController::class, 'destroyContent']);
 
    // User management
    Route::get('/users',                    [AdminController::class, 'indexUsers']);
    Route::patch('/users/{id}/role',        [AdminController::class, 'updateUserRole']);
});