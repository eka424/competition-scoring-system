<?php

use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::middleware('guest')->group(function () {
    // Additional auth routes can be added here if needed
});

Route::middleware('auth')->group(function () {
    // Additional authenticated routes can be added here if needed
});