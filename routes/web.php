<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/events', [PageController::class, 'events'])->name('events');
Route::get('/artists', [PageController::class, 'artists'])->name('artists');