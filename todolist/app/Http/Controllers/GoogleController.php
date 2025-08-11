<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
{
    $googleUser = Socialite::driver('google')->user();
    $email = $googleUser->email;

    // Validar que el correo pertenezca a los dominios permitidos
    $allowedDomains = ['@beltcolombia.com', '@belt.com.co', '@beltforge.com'];
    $isAllowed = false;

    foreach ($allowedDomains as $domain) {
        if (str_ends_with($email, $domain)) {
            $isAllowed = true;
            break;
        }
    }
    $domain = substr(strrchr($email, "@"), 1);
    if (!$isAllowed) {
    return redirect()->route('no-autorizado');
}


    // Buscar si ya existe en la base de datos
    $user = User::where('email', $email)->first();

    if (!$user) {
        // Si no existe, lo crea
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $email,
            'google_id' => $googleUser->id
        ]);
    }

    // Iniciar sesión
    Auth::login($user);

    return redirect('views/home')->with('success', '✅ Gracias por ingresar');

}}

