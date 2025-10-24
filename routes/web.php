<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Halaman profile dashboard (tampilan data)
    Route::get('/profile', function () {
        return view('dashboard', ['user' => Auth::user()]);
    })->name('profile');
    
    // Form edit profile - PASTIKAN INI MENGGUNAKAN ProfileController
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Tambah di web.php
Route::post('/manual-logout', function() {
    Auth::logout();
    return redirect('/');
})->name('manual.logout');

require __DIR__.'/auth.php';