<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ReservationController;

Route::apiResource('resources', ResourceController::class);
Route::apiResource('reservations', ReservationController::class);
