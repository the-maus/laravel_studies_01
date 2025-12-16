<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\SingleActionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/init', [MainController::class, 'initMethod'])->name('init');
Route::get('/view', [MainController::class, 'viewPage'])->name('view');

// route for single action controller
Route::get('/single', SingleActionController::class)->name('single');

// routes for resource Controller
Route::resource('users', UserController::class);

