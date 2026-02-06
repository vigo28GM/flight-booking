<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\AirportController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('welcome');
});

// Flight routes
Route::resource('flights', FlightController::class);
Route::get('/search-flights', [FlightController::class, 'search'])->name('flights.search');

// Airport routes
Route::resource('airports', AirportController::class);

// Booking routes
Route::resource('bookings', BookingController::class);
Route::get('/book-flight/{flight}', [BookingController::class, 'createForFlight'])->name('bookings.createForFlight');
Route::post('/book-flight/{flight}', [BookingController::class, 'storeForFlight'])->name('bookings.storeForFlight');
