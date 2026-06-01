<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/team', [TeamController::class, 'index'])->name('team');

// Cars Routes
Route::prefix('cars')->name('cars.')->group(function () {
    Route::get('/', [CarController::class, 'index'])->name('index');
    Route::get('/search', [CarController::class, 'search'])->name('search');
    Route::get('/{id}', [CarController::class, 'show'])->name('show');
});

// Booking Routes
Route::prefix('booking')->name('booking.')->group(function () {
    Route::get('/create/{carId}', [BookingController::class, 'create'])->name('create');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/confirmation/{id}', [BookingController::class, 'confirmation'])->name('confirmation');
    Route::get('/my-bookings', [BookingController::class, 'myBookings'])->name('my')->middleware('auth');
});

// Contact Routes
Route::prefix('contact')->name('contact.')->group(function () {
    Route::get('/', [ContactController::class, 'index'])->name('index');
    Route::post('/', [ContactController::class, 'store'])->name('store');
});

// Authentication Routes
Auth::routes();

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/cars', [AdminController::class, 'cars'])->name('cars');
    Route::post('/cars', [AdminController::class, 'storeCar'])->name('cars.store');
    Route::delete('/cars/{id}', [AdminController::class, 'deleteCar'])->name('cars.delete');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/approve/{id}', [AdminController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/reject/{id}', [AdminController::class, 'rejectBooking'])->name('bookings.reject');
    Route::post('/bookings/complete/{id}', [AdminController::class, 'completeBooking'])->name('bookings.complete');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
});
