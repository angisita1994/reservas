<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client as GoogleClient;
use Google\Service\Calendar;

class GoogleCalendarController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new GoogleClient();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType('offline');

        return redirect($client->createAuthUrl());
    }

    public function handleGoogleCallback(Request $request)
{
    $client = new GoogleClient();
    $client->setClientId(env('GOOGLE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
    $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

    $token = $client->fetchAccessTokenWithAuthCode($request->code);
    $client->setAccessToken($token);

    // Guardar token en archivo
    $tokenPath = storage_path('app/google-calendar/token.json');
    if (!file_exists(dirname($tokenPath))) {
        mkdir(dirname($tokenPath), 0755, true);
    }
    file_put_contents($tokenPath, json_encode($token));

    return redirect('/crear-evento');
}

    private function getGoogleClient()
    {
        $client = new GoogleClient();
        $client->setApplicationName('Google Calendar API Laravel');
        $client->setScopes(Calendar::CALENDAR);
        $client->setAuthConfig(storage_path('app/credentials.json'));
        $client->setAccessType('offline');
        
        $tokenPath = storage_path('app/google-calendar/token.json');

        if (!file_exists($tokenPath)) {
            return redirect()->route('google.auth'); // Redirigir a autorización si no existe token
        }

        $accessToken = json_decode(file_get_contents($tokenPath), true);

        if (!$accessToken) {
            throw new \Exception('El token no es válido. Por favor, vuelve a autorizar la app.');
        }

$client->setAccessToken($accessToken);


        return $client;
    }

    public function crearEvento()
{
    $client = $this->getGoogleClient();
    $service = new Calendar($client);

    $event = new Calendar\Event([
        'summary' => 'Reunión de prueba',
        'start' => ['dateTime' => '2025-08-13T10:00:00-05:00'],
        'end' => ['dateTime' => '2025-08-13T11:00:00-05:00'],
    ]);

    $service->events->insert('primary', $event);

    return 'Evento creado en Google Calendar';
}
}
