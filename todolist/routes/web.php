<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;


// Página principal
Route::get('/', function () {
    return view('login');
});

// Google Auth
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Home protegido por login
Route::get('/home', function () {return view('home'); })->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Vista de acceso denegado
Route::get('/no-autorizado', function () {return view('no-autorizado'); })->name('no-autorizado');

Route::post('/enviar', [GoogleController::class, 'enviarMensaje']);
