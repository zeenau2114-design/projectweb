<?php

use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RentalController::class, 'index'])->name('home');
Route::post('/rentals/{car}', [RentalController::class, 'store'])->name('rentals.store')->middleware('auth');
