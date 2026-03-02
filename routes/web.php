<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');


// FRONTEND ROUTES
Route::get('/', [HomeController::class, 'index'])->name('frontend.index');



Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
