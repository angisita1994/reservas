<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\GoogleController;
use Illuminate\Support\Facades\Auth;

Route::get('/home', function () { return view('home'); })->middleware('auth');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/', function () { return view('login'); });
Route::get('/auth/google', function () {return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/auth/google/callback', function () {
    $user = Socialite::driver('google')->user();
    $email = $user->getEmail();

    // Validar el dominio del correo
    $allowedDomains = ['beltcolombia.com', 'belt.com.co', 'beltforge.com'];
$domain = substr(strrchr($email, "@"), 1); // obtiene solo el dominio del correo

if (!in_array($domain, $allowedDomains)) {
    return redirect()->route('no-autorizado');


    } else {
        return redirect('/no-autorizado');
    }
});

Route::get('/home', function () {
    return "✅ Gracias por ingresar";
});


Route::get('/no-autorizado', function () {
    return view('no-autorizado');
})->name('no-autorizado');
