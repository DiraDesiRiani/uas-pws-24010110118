<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\EquipmentController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Route;

// JWT
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refresh']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

// R1: Rooms
Route::apiResource('rooms', RoomController::class)->only(['index', 'show']);
Route::apiResource('rooms', RoomController::class)
    ->only(['store', 'update', 'destroy'])
    ->middleware(['auth:api', 'can:manage-studio']);

// R2: Resource Equipments (Zaki)
Route::apiResource('equipments', EquipmentController::class)->only(['index', 'show']);
Route::apiResource('equipments', EquipmentController::class)
    ->only(['store', 'update', 'destroy'])
    ->middleware(['auth:api', 'can:manage-studio']);

// R3: Bookings
Route::middleware('auth:api')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('can:create-booking');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->middleware('can:access-booking,booking');
    Route::match(['put', 'patch'], '/bookings/{booking}', [BookingController::class, 'update'])->middleware('can:access-booking,booking');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->middleware('can:manage-studio');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->middleware('can:access-booking,booking')->name('bookings.cancel');
    Route::patch('/bookings/{booking}/complete', [BookingController::class, 'complete'])->middleware('can:manage-studio')->name('bookings.complete');
});