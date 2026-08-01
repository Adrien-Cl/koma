<?php

use App\Http\Controllers\AnimeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ProducerController;
use App\Http\Livewire\Dashboard;
use App\Http\Livewire\Home;
use App\Http\Livewire\Search;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');

Route::get('/watchlist', Dashboard::class)
    ->middleware('auth')
    ->name('dashboard');

Route::get('/search', Search::class)->name('search');

Route::get('/anime/{malId}', [AnimeController::class, 'show'])
    ->whereNumber('malId')
    ->name('anime.show');

Route::get('/manga/{malId}', [MangaController::class, 'show'])
    ->whereNumber('malId')
    ->name('manga.show');

Route::get('/mangaka/{malId}', [PersonController::class, 'show'])
    ->whereNumber('malId')
    ->name('mangaka.show');

Route::get('/studio/{malId}', [ProducerController::class, 'show'])
    ->whereNumber('malId')
    ->name('studio.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
