<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Show registration form
Route::get('/register', [RegistrationController::class, 'show'])->name('register.form');

// Handle form submission
Route::post('/register', [RegistrationController::class, 'submit'])->name('register.submit');