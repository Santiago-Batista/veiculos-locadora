<?php

namespace App\Http\Controllers;

use App\Models\Carro;
use App\Models\Usuario;
use App\Models\Aluguel;

class HomeController extends Controller
{
    public function index()
    {
        $carros = Carro::all();
        $usuarios = Usuario::all();
        $alugueis = Aluguel::with('usuario', 'carro')->get();

       return view('home', compact('carros', 'usuarios', 'alugueis'));

    }
}
