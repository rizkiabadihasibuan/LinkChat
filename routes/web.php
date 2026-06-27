<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah kita mendaftarkan route aplikasi LinkChat.
|
*/

// Halaman utama LinkChat
Route::get('/', function () {
    return view('linkchat.index');
})->middleware(['auth'])->name('home');

// Redirect dashboard ke halaman LinkChat
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Profile (Bawaan Breeze)
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Route Authentication (Login, Register, Logout, Forgot Password, dll.)
require __DIR__ . '/auth.php';