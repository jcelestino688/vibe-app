<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/generate', [HomeController::class, 'generate'])->name('generate');
// Crawlers and visitors who open the booking endpoint directly should not receive a 4xx.
Route::get('/schedule-call', fn () => redirect('/#schedule', 301))->name('schedule-call-page');
Route::post('/schedule-call', [HomeController::class, 'scheduleCall'])->name('schedule-call');
Route::get('/google/oauth/authorize', [HomeController::class, 'googleAuthorize'])->name('google.oauth.authorize');
Route::get('/google/oauth/callback', [HomeController::class, 'googleCallback'])->name('google.oauth.callback');
