<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $usuario = session('usuario');
        return view('home', compact('usuario'));
    }
}

