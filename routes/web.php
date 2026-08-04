<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::post('/contact', [PortfolioController::class, 'sendMessage'])
    ->name('contact.send')
    ->middleware('throttle:5,1');

Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])
    ->name('cv.download');