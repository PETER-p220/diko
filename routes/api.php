<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DeliveryAgentController;
use App\Http\Controllers\DeliveryAssignmentController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register-provider', [AuthController::class, 'registerProvider']);
Route::post('/login-provider', [AuthController::class, 'loginProvider']);
Route::post('/register-agent', [AuthController::class, 'registerAgent']);
Route::post('/login-agent', [AuthController::class, 'loginAgent']);

// Protected routes - Users
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Providers
    Route::get('/providers', [ProviderController::class, 'index']);
    Route::get('/providers/{id}', [ProviderController::class, 'show']);
    
    // Menu Items
    Route::get('/providers/{providerId}/menu-items', [MenuItemController::class, 'index']);
    Route::get('/menu-items/{id}', [MenuItemController::class, 'show']);
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}/cancel', [OrderController::class, 'cancel']);
});

// Protected routes - Providers
Route::middleware('auth:sanctum')->prefix('provider')->group(function () {
    Route::get('/profile', [ProviderController::class, 'profile']);
    Route::put('/profile', [ProviderController::class, 'update']);
    
    // Menu Items Management
    Route::get('/menu-items', [MenuItemController::class, 'myMenuItems']);
    Route::post('/menu-items', [MenuItemController::class, 'store']);
    Route::put('/menu-items/{id}', [MenuItemController::class, 'update']);
    Route::delete('/menu-items/{id}', [MenuItemController::class, 'destroy']);
    
    // Orders Management
    Route::get('/orders', [OrderController::class, 'providerOrders']);
    Route::put('/orders/{id}/accept', [OrderController::class, 'accept']);
    Route::put('/orders/{id}/decline', [OrderController::class, 'decline']);
});

// Protected routes - Delivery Agents
Route::middleware('auth:sanctum')->prefix('agent')->group(function () {
    Route::get('/profile', [DeliveryAgentController::class, 'profile']);
    Route::put('/profile', [DeliveryAgentController::class, 'update']);
    Route::put('/availability', [DeliveryAgentController::class, 'updateAvailability']);
    
    // Assignments
    Route::get('/assignments', [DeliveryAssignmentController::class, 'myAssignments']);
    Route::put('/assignments/{id}/confirm', [DeliveryAssignmentController::class, 'confirm']);
    Route::put('/assignments/{id}/pickup', [DeliveryAssignmentController::class, 'pickup']);
    Route::put('/assignments/{id}/deliver', [DeliveryAssignmentController::class, 'deliver']);
});

