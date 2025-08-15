<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DisplayWorkcontroller;
use App\Http\Controllers\Homecontroller;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Homecontroller::class, 'Homepage']);
Route::get('/Work',[DisplayWorkcontroller::class, 'HowItWork']);
Route::get('/Team',[TeamController::class, 'Team']);
Route::get('/blog',[BlogController::class, 'Blog']);
Route::get('/contact',[ContactController::class, 'Contact']);
