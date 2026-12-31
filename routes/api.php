<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\EquipmentController;
use Illuminate\Support\Facades\Route;

// JWT
Route::post('/login', [AuthController::class, 'login']);
Route::post('/refresh', [AuthController::class, 'refresh']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

// R2: Resource Equipments (Zaki)
Route::apiResource('equipments', EquipmentController::class)->only(['index', 'show']);
Route::apiResource('equipments', EquipmentController::class)
    ->only(['store', 'update', 'destroy'])
    ->middleware(['auth:api', 'can:manage-studio']);

Route::apiResource('rooms', RoomController::class);
Route::apiResource('bookings', BookingController::class);
Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
Route::patch('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');