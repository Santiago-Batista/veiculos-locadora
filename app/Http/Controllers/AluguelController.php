<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluguel;
use App\Models\Carro;
use App\Models\Usuario;

class AluguelController extends Controller
{
    public function index()
    {
        $alugueis = Aluguel::with('usuario', 'carro')->get();
        return view('alugueis.index', compact('alugueis'));
    }

    public function create()
    {
        $usuarios = Usuario::all();
        $carros = Carro::all();

        return view('alugueis.create', compact('usuarios', 'carros'));
    }

    public function store(Request $request)
    {
        Aluguel::create($request->all());

        return redirect()->route('alugueis.index');
    }

    public function edit(Aluguel $aluguel)
    {
        $usuarios = Usuario::all();
        $carros = Carro::all();

        return view('alugueis.edit', compact('aluguel', 'usuarios', 'carros'));
    }

    public function update(Request $request, Aluguel $aluguel)
    {
        $aluguel->update($request->all());

        return redirect()->route('alugueis.index');
    }

    public function destroy(Aluguel $aluguel)
    {
        $aluguel->delete();

        return redirect()->route('alugueis.index');
    }
}
