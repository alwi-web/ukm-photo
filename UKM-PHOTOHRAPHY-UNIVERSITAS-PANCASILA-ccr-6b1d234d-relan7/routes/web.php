<?php

use App\Http\Controllers\ActiveMemberController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');

Route::get('/daftar', [RegistrationController::class, 'show'])->name('register.show');
Route::post('/daftar', [RegistrationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register');

Route::post('/karya/{artwork}/view', [HomeController::class, 'recordView'])
    ->middleware('throttle:60,1')
    ->name('artworks.view');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');

// anggota yang sudah aktif: buat akun sendiri dengan kode dari Admin UKM
Route::get('/daftar/anggota-aktif', [ActiveMemberController::class, 'show'])->name('register.active');
Route::post('/daftar/anggota-aktif', [ActiveMemberController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.active.store');

// lupa password
Route::middleware('guest')->group(function () {
    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:3,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});
