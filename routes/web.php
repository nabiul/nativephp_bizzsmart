<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BizzAuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

// Login Route
Route::get('/login', [BizzAuthController::class, 'showLogin'])->name('login');

Route::post('/login', [BizzAuthController::class, 'login'])->name('login.post');

// App registration endpoint
Route::post('/register-app', [\App\Http\Controllers\BizzSetupController::class, 'registerApp'])->name('register.app');

// Logout
Route::post('/logout', [BizzAuthController::class, 'logout'])->name('logout');

// App Routes
Route::prefix('app')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pos', function () {
        return view('app/pos');
    })->name('pos');

    Route::get('/hr', function () {
        return view('app/hr');
    })->name('hr');

    Route::get('/reports', function () {
        return view('app/reports');
    })->name('reports');

    Route::get('/contacts', [\App\Http\Controllers\ContactsController::class, 'index'])->name('contacts');

    Route::post('/contacts/create', [\App\Http\Controllers\ContactsController::class, 'store'])->name('contacts.create');

    Route::post('/contacts/{id}/edit', [\App\Http\Controllers\ContactsController::class, 'update']);

    Route::delete('/contacts/{id}/{current_location}/destroy', [\App\Http\Controllers\ContactsController::class, 'destroy'])->name('contacts.destroy');
});
