<?php

use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Authentication Routes (for Filament)
Route::redirect('/login', '/admin/login')->name('login');
Route::redirect('/register', '/admin/register')->name('register');

Route::get('/rentals', [RentalController::class, 'index'])->name('home');
Route::post('/rentals/{car}', [RentalController::class, 'store'])->name('rentals.store')->middleware('auth');
