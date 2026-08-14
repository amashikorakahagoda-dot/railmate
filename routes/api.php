<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{
    AuthController,
    StationController,
    TrainController,
    RouteController,
    JourneyController,
    NotificationController,
    FeedbackController,
    AdminController
};

Route::prefix('v1')->group(function () {
    
    // Public Routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::get('stations/search', [StationController::class, 'search']);
    Route::get('trains/list', [TrainController::class, 'list']);
    Route::get('routes/available', [RouteController::class, 'available']);
    Route::get('stations/nearby', [StationController::class, 'nearby']);
    
    // Protected Routes (Require Authentication)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
        
        // Stations
        Route::get('stations', [StationController::class, 'index']);
        Route::get('stations/{id}', [StationController::class, 'show']);
        
        // Trains
        Route::get('trains', [TrainController::class, 'index']);
        Route::get('trains/{id}', [TrainController::class, 'show']);
        
        // Routes
        Route::get('routes', [RouteController::class, 'index']);
        Route::get('routes/{id}', [RouteController::class, 'show']);
        Route::get('routes/search', [RouteController::class, 'searchRoutes']);
        
        // Journey
        Route::post('journey/start', [JourneyController::class, 'start']);
        Route::put('journey/{id}/end', [JourneyController::class, 'end']);
        Route::get('journey/active', [JourneyController::class, 'activeJourney']);
        Route::post('journey/{id}/log', [JourneyController::class, 'logLocation']);
        // Route::get('journey/{id}/track', [JourneyController::class, 'track']);
        Route::get('journey/history', [JourneyController::class, 'history']);
        Route::post('journey/{id}/favorite', [JourneyController::class, 'toggleFavorite']);
        
        // Notifications
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::put('notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);
        
        // Feedback
        Route::post('feedback', [FeedbackController::class, 'store']);
        Route::get('feedback', [FeedbackController::class, 'index']);
        
        // Emergency
        Route::post('emergency/contact', [AuthController::class, 'addEmergencyContact']);
        Route::get('emergency/contacts', [AuthController::class, 'getEmergencyContacts']);
        Route::post('emergency/sos', [JourneyController::class, 'sosAlert']);
        
        // Admin Routes
        Route::middleware('admin')->prefix('admin')->group(function () {
            Route::apiResource('stations', AdminController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('trains', AdminController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('routes', AdminController::class)->only(['store', 'update', 'destroy']);
            Route::apiResource('schedules', AdminController::class)->only(['store', 'update', 'destroy']);
            Route::get('users', [AdminController::class, 'users']);
            Route::get('analytics', [AdminController::class, 'analytics']);
            Route::post('send-notification', [AdminController::class, 'sendNotification']);
        });
    });
});