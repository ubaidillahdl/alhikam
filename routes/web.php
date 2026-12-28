<?php

use App\Http\Controllers\FaqController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::post('/faq/{faq}/view', [FaqController::class, 'trackView'])
    ->name('faq.track-view')
    ->middleware('throttle:30,1');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/ppdb/login', [LoginController::class, 'create'])->name('ppdb.login');
    Route::post('/ppdb/login', [LoginController::class, 'store'])->name('ppdb.login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/ppdb/logout', [LoginController::class, 'destroy'])->name('ppdb.logout');
    Route::get('/ppdb/dashboard', fn() => view('ppdb.dashboard'))->name('ppdb.dashboard');
});
