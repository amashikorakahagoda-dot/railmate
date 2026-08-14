<?php

use Illuminate\Support\Facades\Route;

// --- Web Auth Controller ---
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\PassengerJourneyController;

// --- Admin Controllers ---
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\StationController;
use App\Http\Controllers\Admin\TrainController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Api\V1\JourneyController;

// ==========================================
// 1. Authentication Routes (Register & Login)
// ==========================================

// Register (GET: පිටුව පෙන්වන්න, POST: දත්ත යවා Register කරන්න)
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Login (GET: පිටුව පෙන්වන්න, POST: දත්ත යවා Login කරන්න)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
// Passenger Dashboard Route (Middleware 'auth' එක අනිවාර්යයි!)
// Passenger Dashboard
Route::get('/passenger/dashboard', function () {
    return view('passenger.dashboard');
})->name('passenger.dashboard')->middleware('auth');

// Passenger Journey Routes
Route::middleware('auth')->prefix('passenger')->name('passenger.')->group(function () {
    Route::get('/start-journey', [PassengerJourneyController::class, 'create'])->name('journey.create');
    Route::post('/start-journey', [PassengerJourneyController::class, 'store'])->name('journey.store');
    Route::get('/journey/{id}/track', [PassengerJourneyController::class, 'track'])->name('journey.track');
    
    // 👈 මේ පේළිය අනිවාර්යයෙන්ම එකතු කරන්න!
    Route::get('/journey/{id}/api-track', [PassengerJourneyController::class, 'apiTrack']);
});

// ==========================================
// 2. Admin Panel Routes
// ==========================================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// admin ප්‍රිෆික්ස් එක සහිතව, අතිරේක middleware සමඟ
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Admin Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Resource Routes
    Route::resource('stations', StationController::class);
    Route::resource('trains', TrainController::class);
    Route::resource('routes', RouteController::class);
    Route::resource('schedules', ScheduleController::class);
    Route::resource('users', UserController::class);
    Route::resource('feedback', FeedbackController::class);
Route::post('schedules/bulk-create', [ScheduleController::class, 'bulkCreate'])->name('schedules.bulkCreate');
    // අමතර Admin Routes
    Route::get('analytics', [AdminController::class, 'analytics'])->name('analytics');
    Route::post('send-notification', [AdminController::class, 'sendNotification'])->name('send-notification');
});


