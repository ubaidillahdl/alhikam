<?php

use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;

Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

Route::post('/faq/{faq}/view', [FaqController::class, 'trackView'])
    ->name('faq.track-view')
    ->middleware('throttle:30,1');