<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::fallback(function () {
    return view('welcome');
});



Route::middleware('auth')
    ->prefix('/app')
    ->group(function () {

        // Home Page
        Route::get('/', [MainPageController::class, 'index'])
        ->name('app.home');


        // Send Message
        Route::post('/messages', [MessageController::class, 'store'])
            ->name('send.message');


        // Open Chat
        Route::get('/chat/{user}', [ChatController::class, 'openChat'])
            ->name('chat.open');






        // 
    });












Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
