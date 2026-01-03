<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicReservationController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/app', 'app');

Route::get('/site', [PublicReservationController::class, 'show'])->name('site.form');
Route::post('/site/reserver', [PublicReservationController::class, 'store'])->name('site.reserve');
Route::get('/site/reserver', function () {
    return redirect()->route('site.form');
});
