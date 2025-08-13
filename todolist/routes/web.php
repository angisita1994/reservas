<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GoogleCalendarController;
use Google\Service\Calendar;


// Página principal
Route::get('/', function () {return view('login'); });

// Google Auth
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Home protegido por login
Route::get('/home', function () {return view('home'); })->middleware('auth');

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Vista de acceso denegado
Route::get('/no-autorizado', function () {return view('no-autorizado'); })->name('no-autorizado');

Route::post('/enviar', [GoogleController::class, 'enviarMensaje']);

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/google-login', [GoogleCalendarController::class, 'redirectToGoogle']);
Route::get('/google/redirect', [GoogleCalendarController::class, 'redirectToGoogle']);
Route::get('/google/callback', [GoogleCalendarController::class, 'handleGoogleCallback']);
Route::get('/crear-evento', [GoogleCalendarController::class, 'crearEvento']);

Route::get('/test-google', [GoogleCalendarController::class, 'crearEvento']);


use Illuminate\Support\Facades\Storage;

Route::get('/test-json', function () {
    $path = storage_path('app/credentials.json');

    if (!file_exists($path)) {
        return "El archivo NO existe en: " . $path;
    }

    $data = json_decode(file_get_contents($path), true);

    return $data ?: "No se pudo decodificar el JSON.";
});


