<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

// Login Route
Route::get('/login', function () {
    return view('app/login');
})->name('login');

Route::post('/login', function () {
    // Handle login logic here
    return redirect('/app/dashboard');
})->name('login.post');

// App Routes
Route::prefix('app')->group(function () {
    Route::get('/dashboard', function () {
        return view('app/dashboard');
    })->name('dashboard');

    Route::get('/pos', function () {
        return view('app/pos');
    })->name('pos');

    Route::get('/hr', function () {
        return view('app/hr');
    })->name('hr');

    Route::get('/reports', function () {
        return view('app/reports');
    })->name('reports');
});
