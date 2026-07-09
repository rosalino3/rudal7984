<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PropertiesController;
use App\Http\Controllers\Frontend\DivisionsController;
use App\Http\Controllers\Frontend\SocialController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\LiveStreamController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properties', [PropertiesController::class, 'index'])->name('properties.index');
Route::get('/divisions', [DivisionsController::class, 'index'])->name('divisions.index');
Route::get('/social', [SocialController::class, 'index'])->name('social.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
// Live Stream
Route::get('/live', [LiveStreamController::class, 'index'])->name('live');
