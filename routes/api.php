<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Organizer\TicketController as OrganizerTicketController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Common authenticated user routes
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Booking routes (for customers)
    Route::middleware('role:customer')->group(function () {
        // Booking routes
        Route::post('tickets/{ticket}/bookings', [BookingController::class, 'store']);
        Route::get('bookings', [BookingController::class, 'index']);
        Route::get('bookings/{booking}', [BookingController::class, 'show']);
        Route::put('bookings/{booking}', [BookingController::class, 'update']);
        Route::put('bookings/{booking}/cancel', [BookingController::class, 'cancel']);
        
        // Payment routes
        Route::post('bookings/{booking}/payment', [PaymentController::class, 'store']);
        Route::get('payments/{payment}', [PaymentController::class, 'show']);
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('events', EventController::class);
        Route::apiResource('tickets', TicketController::class);
        Route::apiResource('bookings', AdminBookingController::class);
        Route::apiResource('payments', AdminPaymentController::class);
    });

    // Organizer routes
    Route::prefix('organizer')->middleware('role:organizer')->group(function () {
        // Event routes
        Route::apiResource('events', \App\Http\Controllers\Organizer\EventController::class);
        
        // Ticket routes
        Route::post('events/{event}/tickets', [OrganizerTicketController::class, 'store']);
        Route::put('tickets/{ticket}', [OrganizerTicketController::class, 'update']);
        Route::delete('tickets/{ticket}', [OrganizerTicketController::class, 'destroy']);
    });
});