<?php

use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    
    // Owner routes
    Route::prefix('owner')->group(function () {
        Route::get('/motors', 'OwnerMotorController@index');
        Route::post('/motors', 'OwnerMotorController@store');
        Route::get('/revenue', 'OwnerRevenueController@index');
    });

    // Renter routes
    Route::get('/motors', 'MotorController@index');
    Route::prefix('bookings')->group(function () {
        Route::post('/', 'BookingController@store');
        Route::get('/history', 'BookingController@history');
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::patch('/motors/{id}/verify', 'AdminMotorController@verify');
        Route::patch('/bookings/{id}/confirm', 'AdminBookingController@confirm');
        Route::get('/reports/revenue', 'AdminReportController@revenue');
    });
});
