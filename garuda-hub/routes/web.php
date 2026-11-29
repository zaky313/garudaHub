<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RatingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('projects.index'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Wajib login. Harus didaftarkan SEBELUM rute publik di bawah
// supaya projects/create tidak dikira projects/{project}.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('projects', ProjectController::class)->except(['index', 'show']);

    Route::post('projects/{project}/bids', [BidController::class, 'store'])->name('bids.store');
    Route::post('projects/{project}/bids/{bid}/pick', [BidController::class, 'pick'])->name('bids.pick');
    Route::delete('bids/{bid}', [BidController::class, 'destroy'])->name('bids.destroy');

    Route::post('projects/{project}/ratings', [RatingController::class, 'store'])->name('projects.ratings.store');
});

// Publik: hanya melihat
Route::resource('projects', ProjectController::class)->only(['index', 'show']);