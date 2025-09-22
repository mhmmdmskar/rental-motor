<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\OwnerBookingController;
use App\Http\Controllers\AdminRevenueController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\AdminMotorController;

// Redirect to login page
Route::get('/', function () {
    return redirect()->route('login');
});

// Default dashboard with role-based redirect
Route::get('/dashboard', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('pemilik')) {
            return redirect()->route('owner.dashboard');
        } elseif ($user->hasRole('penyewa')) {
            return redirect()->route('penyewa.dashboard');
        }
    }
    return redirect()->route('login');
})->name('dashboard');

// Profile (common)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ================== ADMIN ==================
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', fn() => view('dashboard.admin'))->name('dashboard');
        Route::get('/revenue', [AdminRevenueController::class, 'index'])->name('revenue.index');
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        Route::get('/motors', [AdminMotorController::class, 'index'])->name('motors.index');
        Route::get('/motors/{motor}/edit', [AdminMotorController::class, 'edit'])->name('motors.edit');
        Route::put('/motors/{motor}', [AdminMotorController::class, 'update'])->name('motors.update');
    });

// ================== PEMILIK ==================
Route::middleware(['auth','role:pemilik'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [App\Http\Controllers\Owner\DashboardController::class, 'index'])->name('dashboard');
        
        // Motors Management
        Route::resource('motors', App\Http\Controllers\Owner\MotorController::class);
        
        // Bookings Management
        Route::get('/bookings', [App\Http\Controllers\Owner\BookingController::class, 'index'])->name('bookings.index');
        Route::post('/bookings/{booking}/approve', [App\Http\Controllers\Owner\BookingController::class, 'approve'])->name('bookings.approve');
        Route::post('/bookings/{booking}/reject', [App\Http\Controllers\Owner\BookingController::class, 'reject'])->name('bookings.reject');
        
        // Reports
        Route::get('/reports', [App\Http\Controllers\Owner\ReportController::class, 'index'])->name('reports.index');
    });

// ================== PENYEWA ==================
Route::middleware(['auth','role:penyewa'])->prefix('penyewa')->group(function () {
    Route::get('/dashboard', fn() => view('dashboard.penyewa'))->name('penyewa.dashboard');
    Route::resource('bookings', BookingController::class)->only(['index','create','store']);
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{booking}', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments/{booking}', [PaymentController::class, 'store'])->name('payments.store');
});
 
require __DIR__.'/auth.php';