<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('chat'))->middleware('auth');
Route::get('/dashboard', fn() => redirect()->route('chat'))->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('/chat/messages/{user}', [ChatController::class, 'messages']);
    Route::post('/chat/send', [ChatController::class, 'send']);
    Route::post('/chat/read/{user}', [ChatController::class, 'markRead']);
    Route::post('/chat/heartbeat', [ChatController::class, 'heartbeat']);
    Route::delete('/chat/{user}', [ChatController::class, 'deleteChat']);
    Route::get('/chat/profile/{user}', [ChatController::class, 'userProfile']);
    Route::get('/chat/stickers', [ChatController::class, 'stickers']);

    // Contacts
    Route::get('/contacts', [ContactController::class, 'index']);
    Route::post('/contacts', [ContactController::class, 'store']);
    Route::delete('/contacts/{user}', [ContactController::class, 'destroy']);

    // Groups
    Route::get('/groups', [GroupController::class, 'index']);
    Route::post('/groups', [GroupController::class, 'store']);
    Route::get('/groups/{group}/messages', [GroupController::class, 'messages']);
    Route::post('/groups/{group}/send', [GroupController::class, 'send']);
    Route::get('/groups/{group}/info', [GroupController::class, 'info']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
